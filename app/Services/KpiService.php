<?php

namespace App\Services;

use App\Services\ComplaintService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * KpiService — คำนวณตัวชี้วัดคุณภาพ (KPI) ของกระบวนการควบคุมเอกสาร QMES จากข้อมูลจริงในฐานข้อมูล
 *
 * แหล่งข้อมูล:
 *  - dar_requests               : คำขอขึ้นทะเบียน/แก้ไข/ยกเลิก + workflow_history (เวลาแต่ละขั้น)
 *  - document_distributions     : การแจกจ่ายเอกสาร
 *  - distribution_recipients    : ผู้รับและสถานะการรับทราบ
 *  - calibration_certificates   : ใบรับรองสอบเทียบเครื่องมือวัด (วันครบกำหนด)
 *  - documents                  : ทะเบียนเอกสาร (Master List)
 *  - storage/app/complaint_records.json : เรื่องร้องเรียน DCC Online
 */
class KpiService
{
    /** เป้าหมายตัวชี้วัด (ปรับได้ที่นี่ที่เดียว) */
    public const TARGETS = [
        'dar_cycle_days'     => 7,    // ระยะเวลาดำเนินการ DAR เฉลี่ย ≤ 7 วัน
        'dar_sla_rate'       => 90,   // DAR เสร็จภายใน SLA ≥ 90%
        'ack_rate'           => 95,   // รับทราบเอกสารแจกจ่าย ≥ 95%
        'ack_ontime_days'    => 7,    // รับทราบภายใน 7 วันหลังแจกจ่าย
        'ack_ontime_rate'    => 90,   // รับทราบตรงเวลา ≥ 90%
        'calibration_rate'   => 100,  // เครื่องมือวัดอยู่ในอายุสอบเทียบ 100%
        'complaint_closure'  => 80,   // ปิดเรื่องร้องเรียน ≥ 80%
        'review_cycle_years' => 1,    // รอบการทบทวนเอกสาร 1 ปี
        'cal_due_soon_days'  => 30,   // แจ้งเตือนสอบเทียบล่วงหน้า 30 วัน
    ];

    protected Carbon $today;

    public function __construct()
    {
        $this->today = Carbon::today();
    }

    /* =========================================================
     * PUBLIC API
     * ========================================================= */

    public function availableYears(): array
    {
        $years = [];
        if ($this->hasTable('dar_requests')) {
            foreach (DB::table('dar_requests')->get(['date_raw', 'created_at']) as $r) {
                $d = $this->toDate($r->date_raw) ?? $this->toDate($r->created_at);
                if ($d) $years[$d->year] = true;
            }
        }
        $years[$this->today->year] = true;
        krsort($years);
        return array_keys($years);
    }

    public function build(int $year): array
    {
        $dars          = $this->darRecords();
        $darsYear      = array_values(array_filter($dars, fn($d) => $d['submitted'] && $d['submitted']->year === $year));
        $recipients    = $this->recipientRecords();
        $recipientsYr  = array_values(array_filter($recipients, fn($r) => $r['distributed'] && $r['distributed']->year === $year));
        $complaints    = $this->complaintRecords();
        $complaintsYr  = array_values(array_filter($complaints, fn($c) => $c['date'] && $c['date']->year === $year));
        $calibration   = $this->calibrationSummary();
        $documents     = $this->documentSummary();

        $darSummary    = $this->darSummary($darsYear);
        $ackSummary    = $this->ackSummary($recipientsYr);
        $cmpSummary    = $this->complaintSummary($complaintsYr);

        return [
            'year'        => $year,
            'year_th'     => $year + 543,
            'generated'   => Carbon::now()->format('d/m/Y H:i'),
            'targets'     => self::TARGETS,
            'headline'    => $this->headline($darSummary, $ackSummary, $calibration, $cmpSummary),
            'dar'         => $darSummary,
            'ack'         => $ackSummary,
            'calibration' => $calibration,
            'documents'   => $documents,
            'complaints'  => $cmpSummary,
            'quarterly'   => $this->quarterly($darsYear, $recipientsYr, $complaintsYr),
            'monthly'     => $this->monthly($darsYear),
            'backlog'     => $this->backlog($dars), // งานค้างทั้งหมด ไม่จำกัดปี
            'dept_tracking' => $this->departmentTracking($year),
        ];
    }

    /* =========================================================
     * DAR
     * ========================================================= */

    protected function darRecords(): array
    {
        if (!$this->hasTable('dar_requests')) return [];

        $out = [];
        foreach (DB::table('dar_requests')->orderByDesc('id')->get() as $r) {
            $submitted = $this->toDate($r->date_raw) ?? $this->toDate($r->created_at);
            $history   = json_decode((string) $r->workflow_history, true) ?: [];

            // เวลาสิ้นสุด = timestamp ล่าสุดของขั้นตอนที่ Done ใน workflow
            $completedAt = null;
            foreach ($history as $h) {
                $st = strtolower((string) ($h['status'] ?? ''));
                if (!in_array($st, ['done', 'completed', 'approved', 'checkpoint passed'], true)) continue;
                $ts = $this->parseThaiStamp($h['timestamp'] ?? '');
                if ($ts && (!$completedAt || $ts->gt($completedAt))) $completedAt = $ts;
            }

            $type      = (string) $r->status_type;
            $isDone    = $type === 'completed';
            $isCancel  = $type === 'cancelled';
            if ($isDone && !$completedAt) $completedAt = $this->toDate($r->updated_at);

            $cycleDays = ($isDone && $submitted && $completedAt)
                ? round(max(0, $submitted->diffInMinutes($completedAt, false)) / 1440, 1)
                : null;

            $agingDays = (!$isDone && !$isCancel && $submitted)
                ? (int) floor(max(0, $submitted->diffInHours($this->today->copy()->endOfDay(), false)) / 24)
                : null;

            $out[] = [
                'id'          => $r->id,
                'dar_no'      => $r->dar_no,
                'doc_code'    => $r->doc_code,
                'doc_name'    => $r->doc_name,
                'department'  => strtoupper(trim((string) $r->department)) ?: '-',
                'action'      => $this->actionGroup((string) $r->action_type),
                'status_type' => $type,
                'status'      => $r->status_label ?: $r->status,
                'step'        => (int) $r->step_number,
                'requester'   => $r->requester_name,
                'submitted'   => $submitted,
                'completed'   => $completedAt,
                'cycle_days'  => $cycleDays,
                'aging_days'  => $agingDays,
            ];
        }
        return $out;
    }

    protected function actionGroup(string $label): string
    {
        $l = mb_strtolower($label);
        if (str_contains($l, 'ยกเลิก') || str_contains($l, 'cancel')) return 'cancel';
        if (str_contains($l, 'ปรับปรุง') || str_contains($l, 'แก้ไข') || str_contains($l, 'revise')) return 'revise';
        return 'new';
    }

    protected function darSummary(array $dars): array
    {
        $completed = array_filter($dars, fn($d) => $d['status_type'] === 'completed' && $d['cycle_days'] !== null);
        $cycles    = array_column($completed, 'cycle_days');
        $sla       = self::TARGETS['dar_cycle_days'];
        $withinSla = count(array_filter($cycles, fn($c) => $c <= $sla));

        $byAction = ['new' => 0, 'revise' => 0, 'cancel' => 0];
        $byDept   = [];
        foreach ($dars as $d) {
            $byAction[$d['action']]++;
            $byDept[$d['department']] = ($byDept[$d['department']] ?? 0) + 1;
        }
        arsort($byDept);

        sort($cycles);
        $median = null;
        if ($cycles) {
            $mid = intdiv(count($cycles), 2);
            $median = count($cycles) % 2 ? $cycles[$mid] : round(($cycles[$mid - 1] + $cycles[$mid]) / 2, 1);
        }

        return [
            'total'        => count($dars),
            'completed'    => count(array_filter($dars, fn($d) => $d['status_type'] === 'completed')),
            'in_progress'  => count(array_filter($dars, fn($d) => in_array($d['status_type'], ['new', 'process'], true))),
            'cancelled'    => count(array_filter($dars, fn($d) => $d['status_type'] === 'cancelled')),
            'avg_cycle'    => $cycles ? round(array_sum($cycles) / count($cycles), 1) : null,
            'median_cycle' => $median,
            'max_cycle'    => $cycles ? max($cycles) : null,
            'measured'     => count($cycles),
            'within_sla'   => $withinSla,
            'sla_rate'     => $cycles ? round($withinSla / count($cycles) * 100, 1) : null,
            'by_action'    => $byAction,
            'by_dept'      => $byDept,
        ];
    }

    protected function backlog(array $dars): array
    {
        $stepNames = [1 => 'DI ตรวจสอบ', 2 => 'QMR ตรวจสอบ', 3 => 'CEO อนุมัติ', 4 => 'ประกาศใช้'];
        $rows = array_values(array_filter($dars, fn($d) => in_array($d['status_type'], ['new', 'process'], true)));
        usort($rows, fn($a, $b) => ($b['aging_days'] ?? 0) <=> ($a['aging_days'] ?? 0));

        $byStep = [];
        foreach ($stepNames as $n => $label) $byStep[$n] = ['label' => $label, 'count' => 0];
        foreach ($rows as &$r) {
            $r['step_label'] = $stepNames[$r['step']] ?? ('Step ' . $r['step']);
            $r['overdue']    = ($r['aging_days'] ?? 0) > self::TARGETS['dar_cycle_days'];
            if (isset($byStep[$r['step']])) $byStep[$r['step']]['count']++;
        }
        unset($r);

        return [
            'rows'    => $rows,
            'total'   => count($rows),
            'overdue' => count(array_filter($rows, fn($r) => $r['overdue'])),
            'by_step' => array_values(array_filter($byStep, fn($s, $k) => $k < 4, ARRAY_FILTER_USE_BOTH)),
        ];
    }

    /* =========================================================
     * DISTRIBUTION ACKNOWLEDGEMENT
     * ========================================================= */

    protected function recipientRecords(): array
    {
        if (!$this->hasTable('distribution_recipients') || !$this->hasTable('document_distributions')) return [];

        $rows = DB::table('distribution_recipients as r')
            ->join('document_distributions as d', 'd.id', '=', 'r.distribution_id')
            ->get(['r.department', 'r.is_acknowledged', 'r.acknowledged_at', 'r.created_at as r_created', 'd.distributed_date', 'd.created_at as d_created']);

        $out = [];
        foreach ($rows as $r) {
            $dist = $this->parseThaiStamp((string) $r->distributed_date) ?? $this->toDate($r->d_created) ?? $this->toDate($r->r_created);
            $ack  = $r->is_acknowledged ? $this->parseThaiStamp((string) $r->acknowledged_at) : null;
            $out[] = [
                'department'  => strtoupper(trim((string) $r->department)) ?: '-',
                'acked'       => (bool) $r->is_acknowledged,
                'distributed' => $dist,
                'ack_at'      => $ack,
                'ack_days'    => ($dist && $ack) ? round(max(0, $dist->diffInMinutes($ack, false)) / 1440, 1) : null,
            ];
        }
        return $out;
    }

    protected function ackSummary(array $rec): array
    {
        $total  = count($rec);
        $acked  = count(array_filter($rec, fn($r) => $r['acked']));
        $limit  = self::TARGETS['ack_ontime_days'];
        $timed  = array_filter($rec, fn($r) => $r['acked'] && $r['ack_days'] !== null);
        $ontime = count(array_filter($timed, fn($r) => $r['ack_days'] <= $limit));

        $byDept = [];
        foreach ($rec as $r) {
            $k = $r['department'];
            $byDept[$k] ??= ['dept' => $k, 'total' => 0, 'acked' => 0];
            $byDept[$k]['total']++;
            if ($r['acked']) $byDept[$k]['acked']++;
        }
        foreach ($byDept as &$d) $d['rate'] = $d['total'] ? round($d['acked'] / $d['total'] * 100, 1) : 0;
        unset($d);
        usort($byDept, fn($a, $b) => [$a['rate'], -$a['total']] <=> [$b['rate'], -$b['total']]);

        $distCount = 0;
        if ($this->hasTable('document_distributions')) $distCount = DB::table('document_distributions')->count();

        return [
            'total'        => $total,
            'acked'        => $acked,
            'pending'      => $total - $acked,
            'rate'         => $total ? round($acked / $total * 100, 1) : null,
            'ontime'       => $ontime,
            'ontime_rate'  => $timed ? round($ontime / count($timed) * 100, 1) : null,
            'by_dept'      => $byDept,
            'distributions'=> $distCount,
        ];
    }

    /* =========================================================
     * CALIBRATION
     * ========================================================= */

    protected function calibrationSummary(): array
    {
        $empty = ['total' => 0, 'valid' => 0, 'due_soon' => 0, 'overdue' => 0, 'repair' => 0, 'rate' => null, 'list' => []];
        if (!$this->hasTable('calibration_certificates')) return $empty;

        $soonLimit = $this->today->copy()->addDays(self::TARGETS['cal_due_soon_days']);
        $list = [];
        $c = $empty;
        foreach (DB::table('calibration_certificates')->get() as $r) {
            $due = $this->toDate($r->due_date);
            $isRepair = strtolower((string) $r->status) === 'repair';
            $state = 'valid';
            if ($isRepair) $state = 'repair';
            elseif ($due && $due->lt($this->today)) $state = 'overdue';
            elseif ($due && $due->lte($soonLimit)) $state = 'due_soon';

            $c['total']++;
            $c[$state]++;
            if ($state !== 'valid') {
                $list[] = [
                    'name'      => $r->equipment_name,
                    'serial'    => $r->serial_number,
                    'dept'      => $r->department,
                    'cert_no'   => $r->certificate_no,
                    'due'       => $due,
                    'days_left' => $due ? (int) $this->today->diffInDays($due, false) : null,
                    'state'     => $state,
                ];
            }
        }
        usort($list, fn($a, $b) => ($a['days_left'] ?? PHP_INT_MAX) <=> ($b['days_left'] ?? PHP_INT_MAX));
        // นับเครื่องที่อยู่ในอายุสอบเทียบ (valid + due_soon) เทียบกับเครื่องที่ใช้งาน (ไม่นับเครื่องส่งซ่อม)
        $inService = $c['total'] - $c['repair'];
        $c['rate'] = $inService > 0 ? round(($c['valid'] + $c['due_soon']) / $inService * 100, 1) : null;
        $c['list'] = $list;

        $c['requests'] = [];
        if ($this->hasTable('calibration_requests')) {
            $c['requests'] = DB::table('calibration_requests')->select('type', DB::raw('count(*) c'))->groupBy('type')->pluck('c', 'type')->toArray();
        }
        return $c;
    }

    /* =========================================================
     * MASTER LIST / DOCUMENTS
     * ========================================================= */

    protected function documentSummary(): array
    {
        $empty = ['total' => 0, 'active' => 0, 'pending' => 0, 'cancelled' => 0, 'by_type' => [], 'review_due' => [], 'review_overdue' => 0];
        if (!$this->hasTable('documents')) return $empty;

        $typeNames = ['QM' => 'Quality Manual', 'PR' => 'Procedure', 'WI' => 'Work Instruction', 'FM' => 'Form', 'QF' => 'Quality Form', 'PO' => 'Policy', 'DC' => 'Document Control', 'JD' => 'Job Description'];
        $s = $empty;
        $reviewDue = [];
        foreach (DB::table('documents')->get() as $d) {
            $status = (string) $d->status;
            $s['total']++;
            if (str_contains($status, 'ยกเลิก') || stripos($status, 'cancel') !== false) { $s['cancelled']++; continue; }
            if (str_contains($status, 'รอ') || stripos($status, 'pending') !== false) { $s['pending']++; continue; }
            $s['active']++;

            $code = strtoupper((string) $d->type_code) ?: 'OTHER';
            $s['by_type'][$code] ??= ['code' => $code, 'name' => $typeNames[$code] ?? $code, 'count' => 0];
            $s['by_type'][$code]['count']++;

            $eff = $this->toDate($d->effective_date);
            if ($eff) {
                $next = $eff->copy()->addYears(self::TARGETS['review_cycle_years']);
                $daysLeft = (int) $this->today->diffInDays($next, false);
                if ($daysLeft <= 60) {
                    $reviewDue[] = ['code' => $d->code ?: $d->document_code, 'title' => $d->title, 'dept' => $d->department, 'next' => $next, 'days_left' => $daysLeft];
                    if ($daysLeft < 0) $s['review_overdue']++;
                }
            }
        }
        usort($s['by_type'], fn($a, $b) => $b['count'] <=> $a['count']);
        usort($reviewDue, fn($a, $b) => $a['days_left'] <=> $b['days_left']);
        $s['review_due'] = $reviewDue;
        $s['review_rate'] = $s['active'] ? round(($s['active'] - $s['review_overdue']) / $s['active'] * 100, 1) : null;
        return $s;
    }

    /* =========================================================
     * COMPLAINTS
     * ========================================================= */

    protected function complaintRecords(): array
    {
        try {
            $all = (new ComplaintService())->getAllComplaints();
        } catch (\Throwable $e) {
            return [];
        }
        return array_map(fn($c) => [
            'status' => strtolower((string) ($c['status'] ?? 'pending')),
            'date'   => $this->toDate($c['date_raw'] ?? null) ?? $this->parseThaiStamp((string) ($c['created_at'] ?? '')),
        ], $all);
    }

    protected function complaintSummary(array $c): array
    {
        $total  = count($c);
        $closed = count(array_filter($c, fn($x) => in_array($x['status'], ['resolved', 'closed'], true)));
        return [
            'total'   => $total,
            'closed'  => $closed,
            'open'    => $total - $closed,
            'rate'    => $total ? round($closed / $total * 100, 1) : null,
        ];
    }

    /* =========================================================
     * AGGREGATIONS
     * ========================================================= */

    protected function headline(array $dar, array $ack, array $cal, array $cmp): array
    {
        $t = self::TARGETS;
        return [
            [
                'key' => 'cycle', 'label' => 'ระยะเวลาดำเนินการ DAR เฉลี่ย', 'icon' => 'tabler-clock-hour-4',
                'value' => $dar['avg_cycle'], 'unit' => 'วัน', 'target_text' => 'เป้าหมาย ≤ ' . $t['dar_cycle_days'] . ' วัน',
                'pass' => $dar['avg_cycle'] === null ? null : $dar['avg_cycle'] <= $t['dar_cycle_days'],
                'note' => 'จาก ' . $dar['measured'] . ' คำขอที่เสร็จสิ้น · มัธยฐาน ' . ($dar['median_cycle'] ?? '-') . ' วัน',
            ],
            [
                'key' => 'sla', 'label' => 'DAR เสร็จภายใน SLA', 'icon' => 'tabler-target-arrow',
                'value' => $dar['sla_rate'], 'unit' => '%', 'target_text' => 'เป้าหมาย ≥ ' . $t['dar_sla_rate'] . '%',
                'pass' => $dar['sla_rate'] === null ? null : $dar['sla_rate'] >= $t['dar_sla_rate'],
                'note' => $dar['within_sla'] . ' จาก ' . $dar['measured'] . ' คำขอ เสร็จภายใน ' . $t['dar_cycle_days'] . ' วัน',
            ],
            [
                'key' => 'ack', 'label' => 'อัตราการรับทราบเอกสารแจกจ่าย', 'icon' => 'tabler-user-check',
                'value' => $ack['rate'], 'unit' => '%', 'target_text' => 'เป้าหมาย ≥ ' . $t['ack_rate'] . '%',
                'pass' => $ack['rate'] === null ? null : $ack['rate'] >= $t['ack_rate'],
                'note' => 'รับทราบ ' . $ack['acked'] . ' / ' . $ack['total'] . ' คน · ค้าง ' . $ack['pending'] . ' คน',
            ],
            [
                'key' => 'cal', 'label' => 'เครื่องมือวัดอยู่ในอายุสอบเทียบ', 'icon' => 'tabler-ruler-measure',
                'value' => $cal['rate'], 'unit' => '%', 'target_text' => 'เป้าหมาย ' . $t['calibration_rate'] . '%',
                'pass' => $cal['rate'] === null ? null : $cal['rate'] >= $t['calibration_rate'],
                'note' => 'เกินกำหนด ' . $cal['overdue'] . ' · ใกล้ครบ ' . $cal['due_soon'] . ' · ส่งซ่อม ' . $cal['repair'],
            ],
            [
                'key' => 'cmp', 'label' => 'ปิดเรื่องร้องเรียน DCC Online', 'icon' => 'tabler-message-check',
                'value' => $cmp['rate'], 'unit' => '%', 'target_text' => 'เป้าหมาย ≥ ' . $t['complaint_closure'] . '%',
                'pass' => $cmp['rate'] === null ? null : $cmp['rate'] >= $t['complaint_closure'],
                'note' => 'ปิดแล้ว ' . $cmp['closed'] . ' / ' . $cmp['total'] . ' เรื่อง',
            ],
        ];
    }

    protected function quarterly(array $dars, array $rec, array $cmp): array
    {
        $t = self::TARGETS;
        $q = fn(?Carbon $d) => $d ? (int) ceil($d->month / 3) : null;
        $rows = [
            'cycle'   => ['label' => 'ระยะเวลาดำเนินการ DAR เฉลี่ย (วัน)', 'target' => '≤ ' . $t['dar_cycle_days'], 'dir' => 'lte', 'goal' => $t['dar_cycle_days'], 'unit' => '', 'q' => []],
            'sla'     => ['label' => 'DAR เสร็จภายใน SLA ' . $t['dar_cycle_days'] . ' วัน', 'target' => '≥ ' . $t['dar_sla_rate'] . '%', 'dir' => 'gte', 'goal' => $t['dar_sla_rate'], 'unit' => '%', 'q' => []],
            'ack'     => ['label' => 'อัตราการรับทราบเอกสารแจกจ่าย', 'target' => '≥ ' . $t['ack_rate'] . '%', 'dir' => 'gte', 'goal' => $t['ack_rate'], 'unit' => '%', 'q' => []],
            'ontime'  => ['label' => 'รับทราบภายใน ' . $t['ack_ontime_days'] . ' วันหลังแจกจ่าย', 'target' => '≥ ' . $t['ack_ontime_rate'] . '%', 'dir' => 'gte', 'goal' => $t['ack_ontime_rate'], 'unit' => '%', 'q' => []],
            'cmp'     => ['label' => 'ปิดเรื่องร้องเรียน DCC Online', 'target' => '≥ ' . $t['complaint_closure'] . '%', 'dir' => 'gte', 'goal' => $t['complaint_closure'], 'unit' => '%', 'q' => []],
            'volume'  => ['label' => 'จำนวนคำขอ DAR ที่ยื่น (รายการ)', 'target' => '—', 'dir' => null, 'goal' => null, 'unit' => '', 'q' => []],
        ];

        for ($i = 1; $i <= 4; $i++) {
            $dq = array_filter($dars, fn($d) => $q($d['submitted']) === $i);
            $cy = array_column(array_filter($dq, fn($d) => $d['cycle_days'] !== null), 'cycle_days');
            $rows['cycle']['q'][$i]  = $cy ? round(array_sum($cy) / count($cy), 1) : null;
            $rows['sla']['q'][$i]    = $cy ? round(count(array_filter($cy, fn($c) => $c <= $t['dar_cycle_days'])) / count($cy) * 100, 1) : null;
            $rows['volume']['q'][$i] = count($dq) ?: null;

            $rq = array_filter($rec, fn($r) => $q($r['distributed']) === $i);
            $rows['ack']['q'][$i] = $rq ? round(count(array_filter($rq, fn($r) => $r['acked'])) / count($rq) * 100, 1) : null;
            $tq = array_filter($rq, fn($r) => $r['acked'] && $r['ack_days'] !== null);
            $rows['ontime']['q'][$i] = $tq ? round(count(array_filter($tq, fn($r) => $r['ack_days'] <= $t['ack_ontime_days'])) / count($tq) * 100, 1) : null;

            $cq = array_filter($cmp, fn($c) => $q($c['date']) === $i);
            $rows['cmp']['q'][$i] = $cq ? round(count(array_filter($cq, fn($c) => in_array($c['status'], ['resolved', 'closed'], true))) / count($cq) * 100, 1) : null;
        }

        // สถานะรวม = ค่าไตรมาสล่าสุดที่มีข้อมูล
        foreach ($rows as &$r) {
            $latest = null;
            foreach ($r['q'] as $v) if ($v !== null) $latest = $v;
            $r['latest'] = $latest;
            $r['pass'] = ($latest === null || $r['dir'] === null) ? null
                : ($r['dir'] === 'lte' ? $latest <= $r['goal'] : $latest >= $r['goal']);
        }
        unset($r);
        return $rows;
    }

    protected function monthly(array $dars): array
    {
        $labels = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
        $submitted = array_fill(0, 12, 0);
        $completed = array_fill(0, 12, 0);
        $cycleSum  = array_fill(0, 12, 0);
        $cycleCnt  = array_fill(0, 12, 0);
        foreach ($dars as $d) {
            $submitted[$d['submitted']->month - 1]++;
            if ($d['status_type'] === 'completed' && $d['cycle_days'] !== null) {
                $m = ($d['completed'] ?? $d['submitted'])->month - 1;
                if (($d['completed'] ?? $d['submitted'])->year === $d['submitted']->year) {
                    $completed[$m]++;
                    $cycleSum[$m] += $d['cycle_days'];
                    $cycleCnt[$m]++;
                }
            }
        }
        $avg = [];
        for ($i = 0; $i < 12; $i++) $avg[] = $cycleCnt[$i] ? round($cycleSum[$i] / $cycleCnt[$i], 1) : null;
        return ['labels' => $labels, 'submitted' => $submitted, 'completed' => $completed, 'avg_cycle' => $avg];
    }

    /* =========================================================
     * DEPARTMENT KPI TRACKING (REAL DATA FROM DATABASE)
     * ========================================================= */

    public function departmentTracking(int $year): array
    {
        $thaiMonths = [
            1 => 'มกราคม', 2 => 'กุมภาพันธ์', 3 => 'มีนาคม', 4 => 'เมษายน',
            5 => 'พฤษภาคม', 6 => 'มิถุนายน', 7 => 'กรกฎาคม', 8 => 'สิงหาคม',
            9 => 'กันยายน', 10 => 'ตุลาคม', 11 => 'พฤศจิกายน', 12 => 'ธันวาคม'
        ];
        $monthNames = ['JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'];

        // 1. ดึงรายชื่อ 27 หน่วยงานหลักจากฐานข้อมูล (departments table)
        $departments = [];
        if ($this->hasTable('departments')) {
            $departments = DB::table('departments')
                ->where('is_main', 1)
                ->orWhereNull('parent_id')
                ->orderBy('seq')
                ->get(['id', 'seq', 'code', 'name', 'name_th'])
                ->all();
        }

        // Fallback หากตาราง departments ยังไม่มีข้อมูล
        if (empty($departments)) {
            $fallbackList = [
                ['seq' => 1, 'code' => 'IB', 'name' => 'Sale and Marketing Export', 'name_th' => 'ฝ่ายขายและการตลาดต่างประเทศ'],
                ['seq' => 2, 'code' => 'DB', 'name' => 'Sale and Marketing Domestic', 'name_th' => 'ฝ่ายขายและการตลาดในประเทศ'],
                ['seq' => 3, 'code' => 'SS', 'name' => 'System Solution', 'name_th' => 'ฝ่ายระบบโซลูชัน'],
                ['seq' => 4, 'code' => 'ES', 'name' => 'Engineering Solution', 'name_th' => 'ฝ่ายวิศวกรรมโซลูชัน'],
                ['seq' => 5, 'code' => 'PS', 'name' => 'Product Strategy', 'name_th' => 'ฝ่ายกลยุทธ์ผลิตภัณฑ์'],
                ['seq' => 6, 'code' => 'BM', 'name' => 'Business Development', 'name_th' => 'ฝ่ายพัฒนาธุรกิจ'],
                ['seq' => 7, 'code' => 'CC', 'name' => 'Corporate Communication', 'name_th' => 'ฝ่ายสื่อสารองค์กร'],
                ['seq' => 8, 'code' => 'CSP', 'name' => 'Corporate Strategy & Planning', 'name_th' => 'ฝ่ายกลยุทธ์และวางแผนองค์กร'],
                ['seq' => 9, 'code' => 'ACC', 'name' => 'Accounting and Finance', 'name_th' => 'ฝ่ายบัญชีและการเงิน'],
                ['seq' => 10, 'code' => 'PC', 'name' => 'Administration', 'name_th' => 'ฝ่ายบริหารงานทั่วไป / ธุรการ'],
                ['seq' => 11, 'code' => 'LPS', 'name' => 'Lightning Protection System', 'name_th' => 'สายงานระบบป้องกันฟ้าผ่า'],
                ['seq' => 12, 'code' => 'EXO', 'name' => 'Exothermic Welding System', 'name_th' => 'สายงานระบบเชื่อมคายความร้อน'],
                ['seq' => 13, 'code' => 'GR', 'name' => 'Ground Rod', 'name_th' => 'ฝ่ายแท่งกราวด์ (Ground Rod)'],
                ['seq' => 14, 'code' => 'EP', 'name' => 'Electronic Product', 'name_th' => 'ฝ่ายผลิตภัณฑ์อิเล็กทรอนิกส์'],
                ['seq' => 15, 'code' => 'MN', 'name' => 'Plant and Maintenance', 'name_th' => 'ฝ่ายซ่อมบำรุงและโรงงาน'],
                ['seq' => 16, 'code' => 'HA', 'name' => 'Human Assets', 'name_th' => 'ฝ่ายทรัพยากรมนุษย์ (Human Assets)'],
                ['seq' => 17, 'code' => 'ICT', 'name' => 'Information & Communication Technology', 'name_th' => 'ฝ่ายเทคโนโลยีสารสนเทศและการสื่อสาร'],
                ['seq' => 18, 'code' => 'LG', 'name' => 'Logistic', 'name_th' => 'ฝ่ายโลจิสติกส์และการกระจายสินค้า'],
                ['seq' => 19, 'code' => 'QMES', 'name' => 'Quality Management, Environment And Safety', 'name_th' => 'สายงานบริหารคุณภาพ สิ่งแวดล้อม และความปลอดภัย (QMES)'],
                ['seq' => 20, 'code' => 'LAB', 'name' => 'Testing Laboratory', 'name_th' => 'ฝ่ายห้องปฏิบัติการทดสอบ (Testing Lab)'],
                ['seq' => 21, 'code' => 'RI', 'name' => 'Research Planning and Innovation', 'name_th' => 'ฝ่ายวางแผนวิจัยและนวัตกรรม'],
                ['seq' => 22, 'code' => 'I1', 'name' => 'Research and Innovation 1', 'name_th' => 'ฝ่ายวิจัยและนวัตกรรม 1'],
                ['seq' => 23, 'code' => 'I2', 'name' => 'Research and Innovation 2', 'name_th' => 'ฝ่ายวิจัยและนวัตกรรม 2'],
                ['seq' => 24, 'code' => 'I3', 'name' => 'Research and Innovation 3', 'name_th' => 'ฝ่ายวิจัยและนวัตกรรม 3'],
                ['seq' => 25, 'code' => 'I4', 'name' => 'Research and Innovation 4', 'name_th' => 'ฝ่ายวิจัยและนวัตกรรม 4'],
                ['seq' => 26, 'code' => 'IR', 'name' => 'Investor Relations', 'name_th' => 'ฝ่ายนักลงทุนสัมพันธ์'],
                ['seq' => 27, 'code' => 'LAW', 'name' => 'Legal Affairs', 'name_th' => 'ฝ่ายกฎหมายและนิติกรรมสัญญา'],
            ];
            $departments = array_map(fn($item) => (object)$item, $fallbackList);
        }

        // 2. Mapping คำย่อ / แผนกย่อย เพื่อจับคู่เข้าสู่ 27 หน่วยงานหลัก
        $aliases = [
            'IB' => ['IB', 'SALE AND MARKETING EXPORT', 'EXPORT SALE', 'EXPORT'],
            'DB' => ['DB', 'SALE AND MARKETING DOMESTIC', 'DOMESTIC SALE', 'DOMESTIC'],
            'SS' => ['SS', 'SYSTEM SOLUTION'],
            'ES' => ['ES', 'ENGINEERING SOLUTION', 'ENGINEERING', 'ENG'],
            'PS' => ['PS', 'PRODUCT STRATEGY'],
            'BM' => ['BM', 'BUSINESS DEVELOPMENT'],
            'CC' => ['CC', 'CORPORATE COMMUNICATION'],
            'CSP' => ['CSP', 'CORPORATE STRATEGY & PLANNING', 'CORPORATE STRATEGY'],
            'ACC' => ['ACC', 'ACCOUNTING AND FINANCE', 'ACCOUNTING', 'FINANCIAL', 'BUDGETING AND INVESTMENT'],
            'PC' => ['PC', 'ADMINISTRATION', 'PROCUREMENT', 'PURCHASING', 'PUR'],
            'LPS' => ['LPS', 'LIGHTNING PROTECTION SYSTEM', 'LPS1', 'LPS2', 'LPST', 'LIGHTNING PROTECTION SYSTEM 1', 'LIGHTNING PROTECTION SYSTEM 2', 'LPS-EN', 'LPS-PD', 'LPS-PN', 'LPS-QA'],
            'EXO' => ['EXO', 'EXOTHERMIC WELDING SYSTEM', 'MP', 'METAL POWDER', 'GM', 'GRAPHITE MOULD', 'GRAPHITE MOLD', 'MO', 'MOULD ONETIME'],
            'GR' => ['GR', 'GROUND ROD'],
            'EP' => ['EP', 'ELECTRONIC PRODUCT', 'ELECTRONIC PRODUCTS'],
            'MN' => ['MN', 'PLANT AND MAINTENANCE', 'MAINTENANCE', 'MAINT'],
            'HA' => ['HA', 'HUMAN ASSETS', 'HR', 'HAMS', 'HUMAN ASSETS MANAGEMENT', 'HUMAN ASSETS DEVALOPMENT', 'HUMAN ASSETS MANAGEMENT & SEVICE BUILDING'],
            'ICT' => ['ICT', 'INFORMATION & COMMUNICATION TECHNOLOGY', 'INFORMATION COMMUNICATION TECHNOLOGY', 'IT', 'INFRASTRUCTURE'],
            'LG' => ['LG', 'LOGISTIC'],
            'QMES' => ['QMES', 'QUALITY MANAGEMENT, ENVIRONMENT AND SAFETY', 'QA', 'QC', 'QA / QC', 'DCC', 'DCC / HA', 'MS', 'QUALITY MANAGEMENT SYSTEM', 'HAS', 'SAFETY', 'SAFETY & ENVIRONMENT', 'PI', 'IA', 'AUDIT'],
            'LAB' => ['LAB', 'TESTING LABORATORY', 'LAB TEST'],
            'RI' => ['RI', 'RESEARCH PLANNING AND INNOVATION', 'RD'],
            'I1' => ['I1', 'RESEARCH AND INNOVATION 1'],
            'I2' => ['I2', 'RESEARCH AND INNOVATION 2'],
            'I3' => ['I3', 'RESEARCH AND INNOVATION 3'],
            'I4' => ['I4', 'RESEARCH AND INNOVATION 4'],
            'IR' => ['IR', 'INVESTOR RELATIONS', 'INVESTOR RELATION'],
            'LAW' => ['LAW', 'LEGAL AFFAIRS', 'ส่วนงานกฎหมาย'],
        ];

        $toMainCode = function(string $raw) use ($aliases) {
            $clean = strtoupper(trim($raw));
            if (!$clean) return null;
            foreach ($aliases as $code => $keywords) {
                foreach ($keywords as $kw) {
                    if ($clean === $kw || str_contains($clean, $kw)) {
                        return $code;
                    }
                }
            }
            return null;
        };

        // ตั้งต้นเมทริกซ์ 12 เดือนสำหรับแต่ละแผนก
        $matrix = [];
        $deptStats = [];
        foreach ($departments as $d) {
            $matrix[$d->code] = array_fill(1, 12, false);
            $deptStats[$d->code] = [
                'dars' => 0,
                'acks' => 0,
                'docs' => 0,
            ];
        }

        // A. รวบรวมข้อมูลจริงจาก dar_requests ในปีที่เลือก
        if ($this->hasTable('dar_requests')) {
            foreach (DB::table('dar_requests')->get(['department', 'date_raw', 'created_at']) as $r) {
                $date = $this->toDate($r->date_raw) ?? $this->toDate($r->created_at);
                if ($date && $date->year === $year) {
                    $code = $toMainCode($r->department ?? '');
                    if ($code && isset($matrix[$code])) {
                        $matrix[$code][$date->month] = true;
                        $deptStats[$code]['dars']++;
                    }
                }
            }
        }

        // B. รวบรวมข้อมูลจริงจากการรับทราบเอกสาร distribution_recipients
        if ($this->hasTable('distribution_recipients') && $this->hasTable('document_distributions')) {
            $dists = DB::table('distribution_recipients as r')
                ->join('document_distributions as d', 'd.id', '=', 'r.distribution_id')
                ->select('r.department', 'r.acknowledged_at', 'd.distributed_date', 'r.created_at')
                ->get();

            foreach ($dists as $r) {
                $dStr = (string)($r->acknowledged_at ?: $r->distributed_date ?: $r->created_at);
                $date = $this->parseThaiStamp($dStr) ?? $this->toDate($dStr);
                if ($date && $date->year === $year) {
                    $code = $toMainCode($r->department ?? '');
                    if ($code && isset($matrix[$code])) {
                        $matrix[$code][$date->month] = true;
                        $deptStats[$code]['acks']++;
                    }
                }
            }
        }

        // C. รวบรวมข้อมูลจริงจากเอกสารในระบบ documents (effective_date หรือ created_at)
        if ($this->hasTable('documents')) {
            foreach (DB::table('documents')->get(['department', 'effective_date', 'created_at']) as $d) {
                $eff = (string)$d->effective_date;
                $date = $this->parseThaiStamp($eff) ?? $this->toDate($eff) ?? $this->toDate($d->created_at);
                if ($date && $date->year === $year) {
                    $code = $toMainCode($d->department ?? '');
                    if ($code && isset($matrix[$code])) {
                        $matrix[$code][$date->month] = true;
                        $deptStats[$code]['docs']++;
                    }
                }
            }
        }

        // คำนวณผลลัพธ์แต่ละแผนก
        $deptRows = [];
        $totalSentAll = 0;
        $completedCount = 0;
        $latestMonthWithData = 1;

        foreach ($departments as $idx => $d) {
            $mBools = array_values($matrix[$d->code]); // 0..11
            $sent = count(array_filter($mBools));
            $totalSentAll += $sent;

            foreach ($mBools as $mIdx => $val) {
                if ($val && ($mIdx + 1) > $latestMonthWithData) {
                    $latestMonthWithData = $mIdx + 1;
                }
            }

            // ข้อความ Remark สะท้อนข้อมูลบันทึกจริงจากฐานข้อมูล
            $st = $deptStats[$d->code];
            if ($st['dars'] > 0 && $st['acks'] > 0) {
                $remark = "มีคำขอ DAR ({$st['dars']}) และรับทราบเอกสาร ({$st['acks']})";
            } elseif ($st['dars'] > 0) {
                $remark = "มีคำขอขึ้นทะเบียน DAR ({$st['dars']} รายการ)";
            } elseif ($st['acks'] > 0) {
                $remark = "รับทราบเอกสารแจกจ่าย ({$st['acks']} รายการ)";
            } elseif ($st['docs'] > 0) {
                $remark = "มีเอกสารในความรับผิดชอบ ({$st['docs']} ฉบับ)";
            } else {
                $remark = "ยังไม่มีประวัติการส่งในปีนี้";
            }

            $rate = ($sent / 12) * 100;
            // ถือว่าดำเนินการสม่ำเสมอหากมีการส่ง/เคลื่อนไหวอย่างน้อย 3 เดือนขึ้นไป
            $isComplete = $sent >= 3;
            if ($isComplete) {
                $completedCount++;
            }

            $deptRows[] = [
                'no' => $idx + 1,
                'code' => $d->code,
                'name' => $d->name,
                'name_th' => $d->name_th ?? $d->name,
                'months' => $mBools,
                'remark' => $remark,
                'sent_count' => $sent,
                'rate_percent' => number_format($rate, 2) . '%',
                'is_completed' => $isComplete,
            ];
        }

        $totalDepts = count($departments);
        $pendingCount = $totalDepts - $completedCount;
        $totalSlots = $totalDepts * 12;
        $totalUnsent = $totalSlots - $totalSentAll;

        $monthlySent = [];
        $monthlyUnsent = [];
        $monthlyRates = [];

        for ($m = 0; $m < 12; $m++) {
            $cnt = 0;
            foreach ($deptRows as $row) {
                if (!empty($row['months'][$m])) $cnt++;
            }
            $monthlySent[$m] = $cnt;
            $monthlyUnsent[$m] = $totalDepts - $cnt;
            $monthlyRates[$m] = number_format(($cnt / $totalDepts) * 100, 2) . '%';
        }

        // อัตราการส่งสะสมเทียบกับเดือนล่าสุดที่มีข้อมูลจริงในระบบ
        $denom = max(1, $totalDepts * $latestMonthWithData);
        $submissionRate = number_format(($totalSentAll / $denom) * 100, 1) . '%';
        $overallRate = number_format(($totalSentAll / max(1, $totalSlots)) * 100, 1) . '%';

        return [
            'title' => 'KPI Tracking ' . $year,
            'subtitle' => 'การติดตามตัวชี้วัดความสำเร็จของงาน ประจำปี ' . ($year + 543),
            'period_text' => 'ข้อมูลจริงถึงเดือน มกราคม - ' . ($thaiMonths[$latestMonthWithData] ?? 'ปัจจุบัน') . ' ' . ($year + 543),
            'updated_at' => Carbon::now()->format('d/m/Y'),
            'summary' => [
                'total_departments' => $totalDepts,
                'completed_departments' => $completedCount,
                'pending_departments' => $pendingCount,
                'submission_rate' => $submissionRate,
                'total_submissions' => $totalSentAll,
                'total_unsubmitted' => $totalUnsent,
                'overall_rate' => $overallRate,
            ],
            'monthly_summary' => [
                'months' => $monthNames,
                'sent' => $monthlySent,
                'unsent' => $monthlyUnsent,
                'rates' => $monthlyRates,
            ],
            'departments' => $deptRows,
        ];
    }

    /* =========================================================
     * HELPERS
     * ========================================================= */

    protected function hasTable(string $t): bool
    {
        try { return Schema::hasTable($t); } catch (\Throwable $e) { return false; }
    }

    /** แปลงค่าวันที่หลายรูปแบบ (Y-m-d H:i:s / d/m/Y) เป็น Carbon */
    protected function toDate($v): ?Carbon
    {
        if (empty($v)) return null;
        if ($v instanceof \DateTimeInterface) return Carbon::instance($v);
        $s = trim((string) $v);
        if ($s === '' || str_starts_with($s, '0000')) return null;
        if (preg_match('#^(\d{1,2})/(\d{1,2})/(\d{4})#', $s)) return $this->parseThaiStamp($s);
        try { return Carbon::parse($s); } catch (\Throwable $e) { return null; }
    }

    /** แปลง "20/11/2026 07:16 น." หรือ "01/10/2026" (รองรับปี พ.ศ.) เป็น Carbon */
    protected function parseThaiStamp(string $s): ?Carbon
    {
        if (!preg_match('#(\d{1,2})/(\d{1,2})/(\d{4})(?:\s+(\d{1,2}):(\d{2}))?#', $s, $m)) return null;
        $y = (int) $m[3];
        if ($y > 2400) $y -= 543;
        try {
            return Carbon::create($y, (int) $m[2], (int) $m[1], (int) ($m[4] ?? 0), (int) ($m[5] ?? 0));
        } catch (\Throwable $e) {
            return null;
        }
    }
}
