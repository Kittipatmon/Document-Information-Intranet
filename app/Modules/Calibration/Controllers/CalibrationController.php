<?php

namespace App\Modules\Calibration\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CalibrationCertificate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CalibrationController extends Controller
{
    /**
     * 1. ภาพรวมระบบ (Dashboard & Overview)
     */
    public function dashboard()
    {
        return view('content.calibration.dashboard');
    }

    /**
     * 2. ศูนย์อนุมัติคำขอ (ขอขึ้นทะเบียน/แจ้งซ่อมและยกเลิก -- เฉพาะผู้ควบคุม)
     * เชื่อมต่อข้อมูลจริงจากฐานข้อมูล MySQL (ตาราง calibration_requests)
     */
    public function approval(Request $request, $type = 'all')
    {
        try {
            $allRequests = DB::table('calibration_requests')->orderBy('id', 'desc')->get();
        } catch (\Throwable $e) {
            $allRequests = collect();
        }

        // หากยังไม่มีข้อมูลใน DB ให้ตรวจสอบข้อมูลเดิมจาก JSON เพื่อ sync เข้า DB อัตโนมัติ
        if ($allRequests->isEmpty()) {
            $this->syncLegacyRequestsToDb();
            try {
                $allRequests = DB::table('calibration_requests')->orderBy('id', 'desc')->get();
            } catch (\Throwable $e) {
                $allRequests = collect();
            }
        }

        $totalAllCount = $allRequests->count();
        $totalRegCount = $allRequests->where('type', 'registration')->count();
        $totalRepairCount = $allRequests->where('type', 'repair')->count();
        $totalCancelCount = $allRequests->where('type', 'cancellation')->count();

        $pendingRegCount = $allRequests->where('type', 'registration')->whereIn('status', ['pending', 'pending_approval', 'PENDING_APPROVAL'])->count();
        $pendingRepairCount = $allRequests->where('type', 'repair')->whereIn('status', ['pending', 'pending_approval', 'PENDING_APPROVAL'])->count();
        $pendingCancelCount = $allRequests->where('type', 'cancellation')->whereIn('status', ['pending', 'pending_approval', 'PENDING_APPROVAL'])->count();
        $totalPendingCount = $pendingRegCount + $pendingRepairCount + $pendingCancelCount;

        return view('content.calibration.approval', compact(
            'type',
            'allRequests',
            'totalAllCount',
            'totalRegCount',
            'totalRepairCount',
            'totalCancelCount',
            'pendingRegCount',
            'pendingRepairCount',
            'pendingCancelCount',
            'totalPendingCount'
        ));
    }

    /**
     * Sync ข้อมูลเริ่มต้นเข้า DB หากตารางยังว่างอยู่
     */
    protected function syncLegacyRequestsToDb(): void
    {
        try {
            if (!Schema::hasTable('calibration_requests')) {
                return;
            }

            // Sync Registration Requests
            $regFile = storage_path('app/calibration_registration_requests.json');
            if (file_exists($regFile)) {
                $regItems = json_decode(file_get_contents($regFile), true);
                if (is_array($regItems)) {
                    foreach ($regItems as $item) {
                        $reqNo = $item['request_no'] ?? null;
                        if (!$reqNo) continue;
                        $exists = DB::table('calibration_requests')->where('request_no', $reqNo)->exists();
                        if (!$exists) {
                            $st = strtolower($item['status'] ?? 'pending');
                            if ($st === 'pending_approval') $st = 'pending';
                            if ($st === 'rejected_for_revision') $st = 'returned';

                            DB::table('calibration_requests')->insert([
                                'request_no' => $reqNo,
                                'type' => 'registration',
                                'equipment_id' => $item['equipment_id'] ?? null,
                                'equipment_name' => $item['equipment_name'] ?? 'เครื่องมือวัดใหม่',
                                'brand' => $item['brand'] ?? '-',
                                'model' => $item['model'] ?? null,
                                'serial_number' => $item['serial_number'] ?? '-',
                                'department' => $item['department'] ?? 'QA',
                                'category' => $item['category'] ?? '-',
                                'measurement_range' => $item['measurement_range'] ?? '-',
                                'acceptable_error' => $item['acceptable_error'] ?? '-',
                                'urgency_level' => 'ปกติ',
                                'attachment_path' => $item['attachment_path'] ?? null,
                                'requested_by' => $item['requested_by'] ?? 'ผู้ขอขึ้นทะเบียน',
                                'contact_tel' => $item['contact_tel'] ?? '-',
                                'calibration_frequency' => $item['calibration_frequency'] ?? '1 ปี',
                                'calibration_location' => $item['calibration_location'] ?? 'สอบเทียบภายนอก',
                                'status' => $st,
                                'status_label' => $item['status_label'] ?? 'รอดำเนินการอนุมัติ',
                                'part2_data' => !empty($item['log_history']) ? json_encode($item['log_history'], JSON_UNESCAPED_UNICODE) : null,
                                'action_by' => $item['approved_by'] ?? ($item['rejected_by'] ?? null),
                                'action_at' => $item['approved_at'] ?? ($item['rejected_at'] ?? null),
                                'action_comment' => $item['reject_reason'] ?? null,
                                'created_at' => $item['created_at'] ?? now(),
                                'updated_at' => now(),
                            ]);
                        }
                    }
                }
            }

            // Sync Repair Requests
            $repFile = storage_path('app/calibration_repair_requests.json');
            if (file_exists($repFile)) {
                $repItems = json_decode(file_get_contents($repFile), true);
                if (is_array($repItems)) {
                    foreach ($repItems as $item) {
                        $reqNo = $item['request_no'] ?? null;
                        if (!$reqNo) continue;
                        $exists = DB::table('calibration_requests')->where('request_no', $reqNo)->exists();
                        if (!$exists) {
                            $st = strtolower($item['status'] ?? 'pending');
                            DB::table('calibration_requests')->insert([
                                'request_no' => $reqNo,
                                'type' => 'repair',
                                'equipment_id' => $item['equipment_id'] ?? null,
                                'equipment_name' => $item['equipment_name'] ?? 'เครื่องมือแจ้งส่งซ่อม',
                                'brand' => $item['brand'] ?? '-',
                                'model' => $item['model'] ?? null,
                                'serial_number' => $item['serial_number'] ?? '-',
                                'department' => $item['department'] ?? 'QA',
                                'category' => $item['category'] ?? '-',
                                'urgency_level' => $item['urgency_level'] ?? 'ปกติ',
                                'damage_symptom' => $item['damage_symptom'] ?? 'ส่งซ่อมตามอาการชำรุด',
                                'attachment_path' => $item['attachment_path'] ?? null,
                                'requested_by' => $item['requested_by'] ?? 'ผู้แจ้งซ่อม',
                                'contact_tel' => $item['contact_tel'] ?? '-',
                                'status' => $st,
                                'status_label' => $item['status_label'] ?? 'รอผู้ควบคุมอนุมัติ',
                                'action_by' => $item['action_by'] ?? null,
                                'action_at' => $item['action_at'] ?? null,
                                'action_comment' => $item['action_comment'] ?? null,
                                'created_at' => $item['created_at'] ?? now(),
                                'updated_at' => now(),
                            ]);
                        }
                    }
                }
            }

            // Sync Cancellation Requests
            $canFile = storage_path('app/calibration_cancellation_requests.json');
            if (file_exists($canFile)) {
                $canItems = json_decode(file_get_contents($canFile), true);
                if (is_array($canItems)) {
                    foreach ($canItems as $item) {
                        $reqNo = $item['request_no'] ?? null;
                        if (!$reqNo) continue;
                        $exists = DB::table('calibration_requests')->where('request_no', $reqNo)->exists();
                        if (!$exists) {
                            $st = strtolower($item['status'] ?? 'pending');
                            DB::table('calibration_requests')->insert([
                                'request_no' => $reqNo,
                                'type' => 'cancellation',
                                'equipment_id' => $item['equipment_id'] ?? null,
                                'equipment_name' => $item['equipment_name'] ?? 'เครื่องมือขอยกเลิกใช้งาน',
                                'brand' => $item['brand'] ?? '-',
                                'model' => $item['model'] ?? null,
                                'serial_number' => $item['serial_number'] ?? '-',
                                'department' => $item['department'] ?? 'QA',
                                'category' => $item['category'] ?? '-',
                                'cancel_reason' => $item['cancel_reason'] ?? 'ชำรุดซ่อมไม่คุ้มค่า',
                                'reason_detail' => $item['reason_detail'] ?? '-',
                                'attachment_path' => $item['attachment_path'] ?? null,
                                'requested_by' => $item['requested_by'] ?? 'ผู้ขอยกเลิก',
                                'contact_tel' => $item['contact_tel'] ?? '-',
                                'status' => $st,
                                'status_label' => $item['status_label'] ?? 'รอผู้ควบคุมอนุมัติ',
                                'action_by' => $item['action_by'] ?? null,
                                'action_at' => $item['action_at'] ?? null,
                                'action_comment' => $item['action_comment'] ?? null,
                                'created_at' => $item['created_at'] ?? now(),
                                'updated_at' => now(),
                            ]);
                        }
                    }
                }
            }
        } catch (\Throwable $e) {
            \Log::warning('syncLegacyRequestsToDb error: ' . $e->getMessage());
        }
    }

    /**
     * 3. จัดการใบรับรอง / ทะเบียนเครื่องมือวัด (Equipment Master List)
     */
    public function equipment(Request $request)
    {
        $historyFile = storage_path('app/calibration_equipment_history.json');
        $historyItems = file_exists($historyFile) ? json_decode(file_get_contents($historyFile), true) : [];
        if (!is_array($historyItems)) {
            $historyItems = [];
        }

        $requestsFile = storage_path('app/calibration_registration_requests.json');
        $requests = file_exists($requestsFile) ? json_decode(file_get_contents($requestsFile), true) : [];
        $approvedRequests = [];
        
        // Build fast lookup maps for attachments & certificates
        $attachmentMap = [];
        if (is_array($requests)) {
            foreach ($requests as $r) {
                if (($r['status'] ?? '') === 'APPROVED') {
                    $approvedRequests[] = $r;
                }
                $att = $r['attachment_path'] ?? null;
                if ($att) {
                    if (!empty($r['equipment_id'])) $attachmentMap[strtoupper(trim($r['equipment_id']))] = $att;
                    if (!empty($r['serial_number'])) $attachmentMap[strtoupper(trim($r['serial_number']))] = $att;
                    if (!empty($r['request_no'])) $attachmentMap[strtoupper(trim($r['request_no']))] = $att;
                }
            }
        }

        // Also query CalibrationCertificate table for uploaded certificate files
        $allCertificates = CalibrationCertificate::all();
        $dbCertMap = [];
        foreach ($allCertificates as $c) {
            if ($c->certificate_file) {
                $dbCertMap[strtoupper(trim($c->equipment_id))] = 'storage/' . $c->certificate_file;
                if ($c->serial_number) {
                    $dbCertMap[strtoupper(trim($c->serial_number))] = 'storage/' . $c->certificate_file;
                }
            }
        }

        // Attach attachment_path / certificate_file to each historyItem
        foreach ($historyItems as &$item) {
            $eqKey = strtoupper(trim($item['equipment_id'] ?? ''));
            $snKey = strtoupper(trim($item['serial_number'] ?? ''));
            
            $certFile = $dbCertMap[$eqKey] ?? $dbCertMap[$snKey] ?? null;
            $attachFile = $item['attachment_path'] ?? $attachmentMap[$eqKey] ?? $attachmentMap[$snKey] ?? 'uploads/calibration/sample_certificate_mitutoyo.svg';
            
            $item['certificate_file'] = $certFile;
            $item['attachment_path'] = $attachFile;
            $item['effective_certificate_url'] = $certFile ? asset($certFile) : ($attachFile ? asset($attachFile) : null);
        }
        unset($item);

        $qmsDepartments = [];
        try {
            $qmsDepartments = \Illuminate\Support\Facades\DB::table('departments')->get(['code', 'name']);
        } catch (\Throwable $e) {
            $qmsDepartments = [];
        }

        return view('content.calibration.equipment', compact('historyItems', 'approvedRequests', 'qmsDepartments'));
    }

    /**
     * 3.1 จัดการใบรับรองสอบเทียบ (Master Register & Calibration Certificates)
     */
    public function certificates(Request $request)
    {
        $search = $request->get('search');
        $department = $request->get('department');
        $status = $request->get('status');

        $query = CalibrationCertificate::query();

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('equipment_id', 'like', "%{$search}%")
                  ->orWhere('department', 'like', "%{$search}%")
                  ->orWhere('serial_number', 'like', "%{$search}%")
                  ->orWhere('certificate_no', 'like', "%{$search}%")
                  ->orWhere('equipment_name', 'like', "%{$search}%");
            });
        }

        if (!empty($department)) {
            $query->where('department', $department);
        }

        if (!empty($status)) {
            $query->where('status', $status);
        }

        $certificates = $query->orderBy('due_date', 'asc')->get();

        // Build lookup map from registration requests & history for attachment_path
        $requestsFile = storage_path('app/calibration_registration_requests.json');
        $requests = file_exists($requestsFile) ? json_decode(file_get_contents($requestsFile), true) : [];
        $attachmentMap = [];
        if (is_array($requests)) {
            foreach ($requests as $r) {
                $att = $r['attachment_path'] ?? null;
                if ($att) {
                    if (!empty($r['equipment_id'])) $attachmentMap[strtoupper(trim($r['equipment_id']))] = $att;
                    if (!empty($r['serial_number'])) $attachmentMap[strtoupper(trim($r['serial_number']))] = $att;
                    if (!empty($r['request_no'])) $attachmentMap[strtoupper(trim($r['request_no']))] = $att;
                }
            }
        }

        $historyFile = storage_path('app/calibration_equipment_history.json');
        $historyItems = file_exists($historyFile) ? json_decode(file_get_contents($historyFile), true) : [];
        if (is_array($historyItems)) {
            foreach ($historyItems as $h) {
                $att = $h['attachment_path'] ?? null;
                if ($att) {
                    if (!empty($h['equipment_id'])) $attachmentMap[strtoupper(trim($h['equipment_id']))] = $att;
                    if (!empty($h['serial_number'])) $attachmentMap[strtoupper(trim($h['serial_number']))] = $att;
                }
            }
        }

        // Attach attachment_path and effective_file to each certificate
        foreach ($certificates as $cert) {
            $eqKey = strtoupper(trim($cert->equipment_id));
            $snKey = strtoupper(trim($cert->serial_number));
            $att = $attachmentMap[$eqKey] ?? $attachmentMap[$snKey] ?? 'uploads/calibration/sample_certificate_mitutoyo.svg';
            $cert->attachment_path = $att;

            if ($cert->certificate_file) {
                $cert->effective_file = 'storage/' . $cert->certificate_file;
            } elseif ($att) {
                $cert->effective_file = $att;
            } else {
                $cert->effective_file = null;
            }
        }

        // Statistics
        $totalCount = CalibrationCertificate::count();
        $activeCount = CalibrationCertificate::where('status', 'active')->count();
        $repairCount = CalibrationCertificate::where('status', 'repair')->count();
        $dueSoonCount = CalibrationCertificate::where(function($q) {
            $q->where('status', 'due_soon')
              ->orWhere(function($sub) {
                  $sub->where('status', '!=', 'repair')
                      ->whereDate('due_date', '<=', now()->addDays(30))
                      ->whereDate('due_date', '>=', now());
              });
        })->count();

        $stats = [
            'total' => $totalCount,
            'active' => $activeCount,
            'repair' => $repairCount,
            'due_soon' => $dueSoonCount,
        ];

        return view('content.calibration.certificates', compact('certificates', 'stats', 'search', 'department', 'status'));
    }

    /**
     * บันทึกข้อมูลใบรับรองเครื่องมือวัดใหม่ (+ เพิ่มข้อมูลใหม่)
     */
    public function storeCertificate(Request $request)
    {
        $validated = $request->validate([
            'equipment_id' => 'required|string|max:50',
            'department' => 'required|string|max:50',
            'serial_number' => 'required|string|max:100',
            'certificate_no' => 'required|string|max:100',
            'calibration_date' => 'required|date',
            'due_date' => 'required|date',
            'certificate_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'equipment_name' => 'nullable|string|max:150',
            'status' => 'nullable|string|max:30',
            'notes' => 'nullable|string',
        ]);

        $filePath = null;
        if ($request->hasFile('certificate_file')) {
            $file = $request->file('certificate_file');
            $fileName = 'cert_' . preg_replace('/[^a-zA-Z0-9_\-]/', '_', $validated['equipment_id']) . '_' . time() . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('calibration_certificates', $fileName, 'public');
        }

        $status = $validated['status'] ?? 'active';
        $due = \Carbon\Carbon::parse($validated['due_date']);
        if ($status !== 'repair') {
            if ($due->isPast()) {
                $status = 'overdue';
            } elseif ($due->diffInDays(now()) <= 30 && $due->isFuture()) {
                $status = 'due_soon';
            }
        }

        $cert = CalibrationCertificate::create([
            'equipment_id' => strtoupper(trim($validated['equipment_id'])),
            'equipment_name' => $validated['equipment_name'] ?: 'เครื่องมือวัด ' . strtoupper(trim($validated['equipment_id'])),
            'department' => strtoupper(trim($validated['department'])),
            'serial_number' => trim($validated['serial_number']),
            'certificate_no' => trim($validated['certificate_no']),
            'calibration_date' => $validated['calibration_date'],
            'due_date' => $validated['due_date'],
            'certificate_file' => $filePath,
            'status' => $status,
            'recorded_by' => Auth::user()->name ?? 'ผู้ดูแลระบบ QMES',
            'notes' => $validated['notes'] ?? null,
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'ลงทะเบียนผลการสอบเทียบรอบใหม่เรียบร้อยแล้ว!',
                'data' => $cert,
            ]);
        }

        if ($request->input('redirect_to') === 'equipment') {
            return redirect()->route('calibration-equipment')->with('success', 'แนบและบันทึกใบรับรองเครื่องมือวัดสำเร็จเรียบร้อยแล้ว!');
        }

        return redirect()->back()->with('success', 'ลงทะเบียนใบรับรองเครื่องมือวัดสำเร็จเรียบร้อยแล้ว!');
    }

    /**
     * อัปเดตรายละเอียดใบรับรองเครื่องมือวัด (Edit)
     */
    public function updateCertificate(Request $request, $id)
    {
        $cert = CalibrationCertificate::findOrFail($id);

        $validated = $request->validate([
            'equipment_id' => 'required|string|max:50',
            'department' => 'required|string|max:50',
            'serial_number' => 'required|string|max:100',
            'certificate_no' => 'required|string|max:100',
            'calibration_date' => 'required|date',
            'due_date' => 'required|date',
            'certificate_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'equipment_name' => 'nullable|string|max:150',
            'status' => 'nullable|string|max:30',
            'notes' => 'nullable|string',
        ]);

        if ($request->hasFile('certificate_file')) {
            if ($cert->certificate_file && Storage::disk('public')->exists($cert->certificate_file)) {
                Storage::disk('public')->delete($cert->certificate_file);
            }
            $file = $request->file('certificate_file');
            $fileName = 'cert_' . preg_replace('/[^a-zA-Z0-9_\-]/', '_', $validated['equipment_id']) . '_' . time() . '.' . $file->getClientOriginalExtension();
            $cert->certificate_file = $file->storeAs('calibration_certificates', $fileName, 'public');
        }

        $cert->equipment_id = strtoupper(trim($validated['equipment_id']));
        if (!empty($validated['equipment_name'])) {
            $cert->equipment_name = $validated['equipment_name'];
        }
        $cert->department = strtoupper(trim($validated['department']));
        $cert->serial_number = trim($validated['serial_number']);
        $cert->certificate_no = trim($validated['certificate_no']);
        $cert->calibration_date = $validated['calibration_date'];
        $cert->due_date = $validated['due_date'];
        if (isset($validated['status'])) {
            $cert->status = $validated['status'];
        }
        if (isset($validated['notes'])) {
            $cert->notes = $validated['notes'];
        }
        $cert->save();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'บันทึกการแก้ไขข้อมูลสำเร็จ!',
                'data' => $cert,
            ]);
        }

        return redirect()->route('calibration-certificates')->with('success', 'แก้ไขข้อมูลเครื่องมือวัดสำเร็จเรียบร้อยแล้ว!');
    }

    /**
     * ลบรายการข้อมูลใบรับรองเครื่องมือวัด (Delete)
     */
    public function destroyCertificate(Request $request, $id)
    {
        $cert = CalibrationCertificate::findOrFail($id);

        if ($cert->certificate_file && Storage::disk('public')->exists($cert->certificate_file)) {
            Storage::disk('public')->delete($cert->certificate_file);
        }

        $cert->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'ลบรายการข้อมูลสำเร็จ!',
            ]);
        }

        return redirect()->route('calibration-certificates')->with('success', 'ลบรายการข้อมูลเรียบร้อยแล้ว');
    }

    /**
     * 4. ปฏิทินแผนสอบเทียบ (Calibration Schedule Calendar)
     */
    public function calendar(Request $request)
    {
        $historyFile = storage_path('app/calibration_equipment_history.json');
        $historyItems = file_exists($historyFile) ? json_decode(file_get_contents($historyFile), true) : [];
        if (!is_array($historyItems)) {
            $historyItems = [];
        }

        $requestsFile = storage_path('app/calibration_registration_requests.json');
        $requests = file_exists($requestsFile) ? json_decode(file_get_contents($requestsFile), true) : [];
        if (!is_array($requests)) {
            $requests = [];
        }

        $certificates = CalibrationCertificate::all();

        // 1. Build unified equipment catalog
        $equipments = [];

        // 1.1 Load from Equipment History JSON
        foreach ($historyItems as $h) {
            $eqId = trim($h['equipment_id'] ?? '');
            if (!$eqId) continue;
            $key = strtoupper($eqId);
            if (!isset($equipments[$key])) {
                $equipments[$key] = [
                    'equipment_id' => $eqId,
                    'equipment_name' => $h['equipment_name'] ?? ($h['name'] ?? 'เครื่องมือวัด'),
                    'brand' => $h['brand'] ?? '-',
                    'serial_number' => $h['serial_number'] ?? '-',
                    'department' => $h['department'] ?? 'QA',
                    'calibration_frequency' => $h['calibration_frequency'] ?? '1 ปี',
                    'calibration_location' => $h['calibration_location'] ?? ($h['external_institute'] ?? 'สอบเทียบภายนอก'),
                    'status' => strtolower($h['status'] ?? 'active'),
                    'cal_date' => $this->parseDateToIso($h['cal_date'] ?? null),
                    'due_date' => $this->parseDateToIso($h['due_date'] ?? null),
                    'remarks' => $h['status_label'] ?? '',
                ];
            }
        }

        // 1.2 Load / Merge from Calibration Certificates Database
        foreach ($certificates as $c) {
            $eqId = trim($c->equipment_id ?? '');
            if (!$eqId) continue;
            $key = strtoupper($eqId);
            $isoDue = $this->parseDateToIso($c->due_date);
            $isoCal = $this->parseDateToIso($c->calibration_date);

            if (!isset($equipments[$key])) {
                $equipments[$key] = [
                    'equipment_id' => $eqId,
                    'equipment_name' => $c->equipment_name ?: 'เครื่องมือวัด',
                    'brand' => $c->brand ?: '-',
                    'serial_number' => $c->serial_number ?: '-',
                    'department' => $c->department ?: 'QA',
                    'calibration_frequency' => '1 ปี',
                    'calibration_location' => 'ห้องปฏิบัติการที่ได้รับการรับรอง (ISO 17025)',
                    'status' => strtolower($c->status ?: 'active'),
                    'cal_date' => $isoCal,
                    'due_date' => $isoDue,
                    'remarks' => $c->notes ?: '',
                ];
            } else {
                if ($isoDue) $equipments[$key]['due_date'] = $isoDue;
                if ($isoCal) $equipments[$key]['cal_date'] = $isoCal;
                if (!empty($c->status)) $equipments[$key]['status'] = strtolower($c->status);
                if (!empty($c->equipment_name) && ($equipments[$key]['equipment_name'] === 'เครื่องมือวัด' || empty($equipments[$key]['equipment_name']))) {
                    $equipments[$key]['equipment_name'] = $c->equipment_name;
                }
                if (!empty($c->department) && empty($equipments[$key]['department'])) {
                    $equipments[$key]['department'] = $c->department;
                }
            }
        }

        // 1.3 Load from Approved Registration Requests
        foreach ($requests as $r) {
            if (($r['status'] ?? '') !== 'APPROVED') continue;
            $eqId = trim($r['equipment_id'] ?? '');
            if (!$eqId) continue;
            $key = strtoupper($eqId);
            if (!isset($equipments[$key])) {
                $equipments[$key] = [
                    'equipment_id' => $eqId,
                    'equipment_name' => $r['equipment_name'] ?? 'เครื่องมือวัดใหม่',
                    'brand' => $r['brand'] ?? '-',
                    'serial_number' => $r['serial_number'] ?? '-',
                    'department' => $r['department'] ?? 'QA',
                    'calibration_frequency' => $r['calibration_frequency'] ?? '1 ปี',
                    'calibration_location' => $r['calibration_location'] ?? 'สอบเทียบภายนอก',
                    'status' => 'active',
                    'cal_date' => date('Y-m-d', strtotime($r['approved_at'] ?? now())),
                    'due_date' => date('Y-m-d', strtotime('+1 year', strtotime($r['approved_at'] ?? now()))),
                    'remarks' => 'ผ่านการอนุมัติขึ้นทะเบียนใหม่ (QF-QA-02)',
                ];
            }
        }

        // 2. Generate Calendar Events & Yearly Master Plan
        $calendarEvents = [];
        $yearlyTools = [];
        $id = 1;

        foreach ($equipments as $key => $eq) {
            $eqId = $eq['equipment_id'];
            $name = $eq['equipment_name'];
            $brand = $eq['brand'];
            $dept = $eq['department'];
            $freq = $eq['calibration_frequency'] ?: '1 ปี';
            $calType = $eq['calibration_location'] ?: 'ส่งแล็บภายนอก (ISO/IEC 17025)';
            $dueDate = $eq['due_date'];
            $calDate = $eq['cal_date'];
            $rawStatus = $eq['status'];

            // Determine status for calibration due
            $dueStatus = 'upcoming';
            $dueStatusLabel = 'ตามแผนงาน';

            if ($rawStatus === 'repair') {
                $dueStatus = 'repair';
                $dueStatusLabel = 'ส่งซ่อมบำรุง';
            } elseif ($rawStatus === 'overdue' || ($dueDate && $dueDate < '2026-10-01')) {
                $dueStatus = 'overdue';
                $dueStatusLabel = 'เกินกำหนด';
            } elseif ($rawStatus === 'due_soon' || ($dueDate && $dueDate >= '2026-10-01' && $dueDate <= '2026-11-30')) {
                $dueStatus = 'due-soon';
                $dueStatusLabel = 'ครบกำหนด';
            }

            // 2.1 Add Due Date Event if available
            if ($dueDate) {
                $calendarEvents[] = [
                    'id' => $id++,
                    'date' => $dueDate,
                    'controlNo' => $eqId,
                    'toolName' => $name,
                    'brand' => $brand,
                    'department' => $dept,
                    'serialNumber' => $eq['serial_number'] ?? '-',
                    'status' => $dueStatus,
                    'statusLabel' => $dueStatusLabel,
                    'calType' => $calType,
                    'interval' => $freq,
                    'remark' => $dueStatus === 'overdue'
                        ? 'เกินกำหนดส่งสอบเทียบ กรุณาระงับใช้หรือรีบส่งตรวจสอบทันที'
                        : ($dueStatus === 'due-soon'
                            ? 'นัดหมายส่งเข้าห้องแล็บหรือส่งภายนอกตามรอบแผนงาน'
                            : 'แผนงานสอบเทียบประจำรอบถัดไป'),
                ];
            }

            // 2.2 Add Completed Event if calDate is available
            if ($calDate) {
                $calendarEvents[] = [
                    'id' => $id++,
                    'date' => $calDate,
                    'controlNo' => $eqId,
                    'toolName' => $name,
                    'brand' => $brand,
                    'department' => $dept,
                    'serialNumber' => $eq['serial_number'] ?? '-',
                    'status' => 'completed',
                    'statusLabel' => 'สอบเทียบแล้ว',
                    'calType' => $calType,
                    'interval' => $freq,
                    'remark' => 'ดำเนินการสอบเทียบและออกใบรับรองผลเรียบร้อยแล้ว',
                ];
            }

            // 2.3 Build Yearly Matrix Tool Item
            $targetDate = $dueDate ?: $calDate;
            $dueMonth = 9; // default Oct
            $dueYear = 2026;
            if ($targetDate) {
                $parts = explode('-', $targetDate);
                if (count($parts) === 3) {
                    $dueYear = intval($parts[0]);
                    $dueMonth = intval($parts[1]) - 1; // 0-indexed
                }
            }

            $yearlyStatus = $dueStatus === 'due-soon' ? 'due_soon' : $dueStatus;
            if ($rawStatus === 'repair') {
                $yearlyStatus = 'repair';
            } elseif ($calDate && !$dueDate) {
                $yearlyStatus = 'completed';
            }

            $dueMonths = [$dueMonth];
            if (str_contains($freq, '6 เดือน') || str_contains($freq, '6 month')) {
                $cycleMonth = ($dueMonth + 6) % 12;
                $dueMonths = array_values(array_unique([$cycleMonth, $dueMonth]));
                sort($dueMonths);
            }

            $yearlyTools[] = [
                'controlNo' => $eqId,
                'name' => $name,
                'brand' => $brand,
                'dept' => $dept,
                'interval' => $freq,
                'dueMonth' => $dueMonth,
                'dueMonths' => $dueMonths,
                'dueYear' => $dueYear,
                'status' => $yearlyStatus,
            ];
        }

        // Sort events by date ascending
        usort($calendarEvents, function($a, $b) {
            return strcmp($a['date'], $b['date']);
        });

        // 3. Departments list for filter dropdown
        $departments = collect($equipments)->pluck('department')->filter()->unique()->sort()->values()->all();

        return view('content.calibration.calendar', compact('calendarEvents', 'yearlyTools', 'departments'));
    }

    /**
     * แปลงวันที่สตริงในรูปแบบต่างๆ (เช่น '15 พ.ย. 2026', '2026-10-25', '10 Jan 2026') เป็น ISO YYYY-MM-DD
     */
    protected function parseDateToIso(?string $dateStr): ?string
    {
        if (empty($dateStr) || trim($dateStr) === '-' || trim($dateStr) === '') {
            return null;
        }
        $trimmed = trim($dateStr);

        // กรณีเป็น ISO หรือมีเวลาติดมา YYYY-MM-DD...
        if (preg_match('/^(\d{4})-(\d{1,2})-(\d{1,2})/', $trimmed, $m)) {
            return sprintf('%04d-%02d-%02d', $m[1], $m[2], $m[3]);
        }

        // กรณีเป็นตัวย่อเดือนไทย เช่น '15 พ.ย. 2026' หรือ '15 พ.ย. 2569'
        $thaiMonths = [
            'ม.ค.' => '01', 'ก.พ.' => '02', 'มี.ค.' => '03', 'เม.ย.' => '04',
            'พ.ค.' => '05', 'มิ.ย.' => '06', 'ก.ค.' => '07', 'ส.ค.' => '08',
            'ก.ย.' => '09', 'ต.ค.' => '10', 'พ.ย.' => '11', 'ธ.ค.' => '12'
        ];
        foreach ($thaiMonths as $thMonth => $numMonth) {
            if (str_contains($trimmed, $thMonth)) {
                $parts = preg_split('/\s+/', $trimmed);
                if (count($parts) >= 3) {
                    $day = str_pad($parts[0], 2, '0', STR_PAD_LEFT);
                    $year = intval($parts[2]);
                    if ($year > 2500) {
                        $year -= 543;
                    }
                    return sprintf('%04d-%s-%s', $year, $numMonth, $day);
                }
            }
        }

        // Fallback strtotime
        $ts = strtotime($trimmed);
        if ($ts !== false) {
            return date('Y-m-d', $ts);
        }

        return null;
    }

    /**
     * 5. สมุดประวัติเครื่องมือวัด (อ้างอิงฟอร์ม QF-QA-04 History Card)
     */
    public function historyCard(Request $request)
    {
        $historyFile = storage_path('app/calibration_equipment_history.json');
        $equipmentList = file_exists($historyFile) ? json_decode(file_get_contents($historyFile), true) : [];
        if (!is_array($equipmentList)) {
            $equipmentList = [];
        }

        // เช็คคำขอขึ้นทะเบียนที่อนุมัติแล้ว หากยังไม่มีใน history ให้เพิ่มเข้ามา
        $requestsFile = storage_path('app/calibration_registration_requests.json');
        $requests = file_exists($requestsFile) ? json_decode(file_get_contents($requestsFile), true) : [];
        if (is_array($requests)) {
            $existingIds = array_column($equipmentList, 'equipment_id');
            foreach ($requests as $r) {
                if (($r['status'] ?? '') === 'APPROVED' && !empty($r['equipment_id']) && !in_array($r['equipment_id'], $existingIds)) {
                    $equipmentList[] = [
                        'equipment_id' => $r['equipment_id'],
                        'equipment_name' => $r['equipment_name'] ?? '-',
                        'brand' => $r['brand'] ?? '-',
                        'serial_number' => $r['serial_number'] ?? '-',
                        'department' => $r['department'] ?? '-',
                        'custodian' => $r['requested_by'] ?? '-',
                        'category' => $r['category'] ?? 'Dimension',
                        'measurement_range' => $r['measurement_range'] ?? '-',
                        'acceptable_error' => $r['acceptable_error'] ?? '-',
                        'calibration_frequency' => $r['calibration_frequency'] ?? '1 ปี',
                        'calibration_location' => $r['calibration_location'] ?? 'ภายนอก (External)',
                        'external_institute' => $r['external_institute'] ?? '-',
                        'status' => 'ACTIVE',
                        'status_label' => 'พร้อมใช้งาน (In-Cal)',
                        'approved_by' => $r['approved_by'] ?? 'QA Lab',
                        'approved_at' => $r['approved_at'] ?? now()->format('Y-m-d H:i:s'),
                        'created_at' => $r['created_at'] ?? now()->format('Y-m-d H:i:s'),
                        'cal_date' => date('d M Y', strtotime($r['created_at'] ?? now())),
                        'due_date' => date('d M Y', strtotime('+1 year', strtotime($r['created_at'] ?? now()))),
                        'history_records' => [
                            [
                                'date' => date('d M Y', strtotime($r['created_at'] ?? now())),
                                'type' => 'registration',
                                'type_label' => 'ขึ้นทะเบียนใหม่ (QF-QA-02)',
                                'badge_class' => 'bg-label-primary',
                                'result' => 'Passed',
                                'result_badge' => 'bg-success',
                                'error_value' => '0.00',
                                'acceptable_range' => $r['acceptable_error'] ?? '-',
                                'institute' => $r['external_institute'] ?: 'สถาบันสอบเทียบ',
                                'cert_no' => 'REG-' . date('Ymd'),
                                'inspector' => $r['approved_by'] ?? 'QA Lead',
                                'remarks' => 'ขึ้นทะเบียนใหม่ผ่านการอนุมัติและออกรหัสควบคุมแล้ว'
                            ]
                        ]
                    ];
                }
            }
        }

        // ดึงรหัสที่เลือกผ่าน query param หรือค่า default รายการแรก
        $selectedEquipmentId = $request->get('equipment_id', !empty($equipmentList) ? ($equipmentList[0]['equipment_id'] ?? 'EQ-QC-001') : 'EQ-QC-001');

        $selectedEquipment = null;
        foreach ($equipmentList as $item) {
            if (($item['equipment_id'] ?? '') === $selectedEquipmentId) {
                $selectedEquipment = $item;
                break;
            }
        }

        if (!$selectedEquipment && !empty($equipmentList)) {
            $selectedEquipment = $equipmentList[0];
            $selectedEquipmentId = $selectedEquipment['equipment_id'];
        }

        return view('content.calibration.history-card', compact('equipmentList', 'selectedEquipment', 'selectedEquipmentId'));
    }

    /**
     * 5.1 บันทึกรายการประวัติใหม่ลง QF-QA-04 History Card
     */
    public function storeHistoryRecord(Request $request)
    {
        $validated = $request->validate([
            'equipment_id' => 'required|string',
            'action_date' => 'required|string',
            'activity_type' => 'required|string',
            'result' => 'required|string',
            'error_value' => 'nullable|string',
            'institute' => 'nullable|string',
            'cert_no' => 'nullable|string',
            'inspector' => 'required|string',
            'remarks' => 'nullable|string',
        ]);

        $historyFile = storage_path('app/calibration_equipment_history.json');
        $history = file_exists($historyFile) ? json_decode(file_get_contents($historyFile), true) : [];
        if (!is_array($history)) $history = [];

        $badgeClass = 'bg-label-info';
        if (str_contains($validated['activity_type'], 'ซ่อม') || str_contains($validated['activity_type'], 'บำรุง')) {
            $badgeClass = 'bg-label-warning';
        } elseif (str_contains($validated['activity_type'], 'ขึ้นทะเบียน')) {
            $badgeClass = 'bg-label-primary';
        }

        $resultBadge = ($validated['result'] === 'Passed' || $validated['result'] === 'ผ่านเกณฑ์') ? 'bg-success' : (($validated['result'] === 'Repaired' || $validated['result'] === 'ซ่อมแซมแล้ว') ? 'bg-warning' : 'bg-danger');

        $newRecord = [
            'date' => $validated['action_date'],
            'type' => str_contains($validated['activity_type'], 'ซ่อม') ? 'repair' : 'calibration',
            'type_label' => $validated['activity_type'],
            'badge_class' => $badgeClass,
            'result' => $validated['result'],
            'result_badge' => $resultBadge,
            'error_value' => $validated['error_value'] ?: '0.00',
            'acceptable_range' => '-',
            'institute' => $validated['institute'] ?: 'สถาบันมาตรวิทยา',
            'cert_no' => $validated['cert_no'] ?: '-',
            'inspector' => $validated['inspector'],
            'remarks' => $validated['remarks'] ?: 'บันทึกประวัติการดำเนินการ',
        ];

        $found = false;
        foreach ($history as &$h) {
            if (($h['equipment_id'] ?? '') === $validated['equipment_id']) {
                if (!isset($h['history_records']) || !is_array($h['history_records'])) {
                    $h['history_records'] = [];
                }
                array_unshift($h['history_records'], $newRecord);
                $found = true;
                break;
            }
        }
        unset($h);

        if ($found) {
            file_put_contents($historyFile, json_encode($history, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'บันทึกประวัติเครื่องมือวัด (QF-QA-04) สำเร็จเรียบร้อยแล้ว!',
                'record' => $newRecord
            ]);
        }

        return redirect()->route('calibration-history', ['equipment_id' => $validated['equipment_id']])->with('success', 'บันทึกประวัติเครื่องมือวัดสำเร็จเรียบร้อย');
    }

    /**
     * 6. แฟ้มประวัติยกเลิกใช้งาน (Cancelled Equipment Archive)
     */
    public function archive(Request $request)
    {
        $archiveFile = storage_path('app/calibration_archive_records.json');
        $archivedItems = file_exists($archiveFile) ? json_decode(file_get_contents($archiveFile), true) : [];
        if (!is_array($archivedItems)) {
            $archivedItems = [];
        }
        return view('content.calibration.archive', compact('archivedItems'));
    }

    /**
     * 7. หน้าแบบฟอร์มขอขึ้นทะเบียนเครื่องมือวัดใหม่ (QF-QA-02 ส่วนที่ 1)
     */
    public function createRegistration(Request $request)
    {
        $departments = \App\Modules\DAR\Services\DarService::getDepartmentsSSMS04();
        return view('content.calibration.register-qf-qa-02', compact('departments'));
    }

    /**
     * 7.1 บันทึกคำขอขึ้นทะเบียนเครื่องมือวัดใหม่ (อ้างอิงฟอร์ม QF-QA-02 ส่วนที่ 1)
     */
    public function storeRegistration(Request $request)
    {
        if (!auth()->check() && !session()->has('user_name') && !session()->has('emp_code') && !$request->filled('requested_by')) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'กรุณาระบุชื่อผู้ขอขึ้นทะเบียน หรือเข้าสู่ระบบด้วยบัญชีพนักงานก่อนยื่นขอขึ้นทะเบียนเครื่องมือวัดใหม่'
                ], 401);
            }
            return redirect()->route('auth-login-basic')->with('error', 'กรุณาเข้าสู่ระบบก่อนยื่นคำขอ');
        }

        $validated = $request->validate([
            'equipment_name' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'serial_number' => 'nullable|string|max:255',
            'department' => 'required|string|max:50',
            'measurement_range' => 'required|string|max:255',
            'acceptable_error' => 'required|string|max:255',
            'attachment_path' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:10240',
            'requested_by' => 'required|string|max:255',
        ]);

        $filePath = null;
        if ($request->hasFile('attachment_path')) {
            $file = $request->file('attachment_path');
            $ext = strtolower($file->getClientOriginalExtension());
            $cleanBase = preg_replace('/[^a-zA-Z0-9_\-]/', '_', pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
            $fileName = time() . '_' . uniqid() . '_' . $cleanBase . '.' . $ext;
            $destinationPath = public_path('uploads/calibration');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            $file->move($destinationPath, $fileName);
            $filePath = 'uploads/calibration/' . $fileName;
        }

        $requestsFile = storage_path('app/calibration_registration_requests.json');
        $requests = file_exists($requestsFile) ? json_decode(file_get_contents($requestsFile), true) : [];
        if (!is_array($requests)) {
            $requests = [];
        }

        $newId = count($requests) > 0 ? (max(array_column($requests, 'id') ?: [0]) + 1) : 1;
        $reqNo = 'REQ-REG-' . date('Ymd') . '-' . str_pad($newId, 3, '0', STR_PAD_LEFT);

        $newItem = [
            'id' => $newId,
            'request_no' => $reqNo,
            'type' => 'registration',
            'equipment_name' => $validated['equipment_name'],
            'brand' => $validated['brand'],
            'category' => $validated['category'] ?? '-',
            'serial_number' => $validated['serial_number'] ?? '-',
            'department' => $validated['department'],
            'measurement_range' => $validated['measurement_range'],
            'acceptable_error' => $validated['acceptable_error'],
            'attachment_path' => $filePath,
            'requested_by' => $validated['requested_by'],
            'contact_tel' => $request->input('contact_tel', '-'),
            'calibration_frequency' => '1 ปี',
            'calibration_location' => 'สอบเทียบภายนอก',
            'created_at' => now()->format('Y-m-d H:i:s'),
            'status' => 'pending',
            'status_label' => 'รอดำเนินการอนุมัติ (Pending Approval)',
            'form_code' => 'QF-QA-02',
            'form_name' => 'ใบขอขึ้นทะเบียนเครื่องมือวัด (ส่วนที่ 1 ส่วนของผู้ขอขึ้นทะเบียน)',
        ];

        // บันทึกลง MySQL Database (ตาราง calibration_requests) โดยตรง
        try {
            DB::table('calibration_requests')->insert([
                'request_no' => $reqNo,
                'type' => 'registration',
                'equipment_name' => $validated['equipment_name'],
                'brand' => $validated['brand'],
                'serial_number' => $validated['serial_number'] ?? '-',
                'department' => $validated['department'],
                'category' => $validated['category'] ?? '-',
                'measurement_range' => $validated['measurement_range'],
                'acceptable_error' => $validated['acceptable_error'],
                'urgency_level' => 'ปกติ',
                'attachment_path' => $filePath,
                'requested_by' => $validated['requested_by'],
                'contact_tel' => $request->input('contact_tel', '-'),
                'calibration_frequency' => '1 ปี',
                'calibration_location' => 'สอบเทียบภายนอก',
                'status' => 'pending',
                'status_label' => 'รอดำเนินการอนุมัติ (Pending Approval)',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (\Throwable $e) {
            \Log::warning('DB insert calibration_requests registration error: ' . $e->getMessage());
        }

        array_unshift($requests, $newItem);
        file_put_contents($requestsFile, json_encode($requests, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'ส่งเรื่องขอขึ้นทะเบียนเครื่องมือวัด (QF-QA-02) เรียบร้อยแล้ว! เรื่องถูกส่งไปยังศูนย์อนุมัติคำขอ (สำหรับเจ้าหน้าที่ควบคุม) เพื่อรอออกรหัสอุปกรณ์และอนุมัติขึ้นทะเบียน',
                'data' => $newItem,
            ]);
        }

        return redirect()->back()->with('success', 'ส่งเรื่องขอขึ้นทะเบียนเครื่องมือวัด (QF-QA-02) สำเร็จ! เลขที่คำขอ: ' . $reqNo . ' เรื่องถูกส่งไปยังศูนย์อนุมัติคำขอเรียบร้อยแล้ว');
    }

    /**
     * 7.2 อนุมัติคำขอขึ้นทะเบียน พร้อมกรอกข้อมูลส่วนที่ 2 (สำหรับเจ้าหน้าที่ควบคุมเครื่องมือ)
     */
    public function approveRegistrationPart2(Request $request)
    {
        $validated = $request->validate([
            'request_no' => 'required|string',
            'equipment_id' => 'required|string|max:100',
            'calibration_frequency' => 'required|string|max:100',
            'calibration_location' => 'required|string|max:100',
            'external_institute' => 'nullable|string|max:255',
            'approved_by' => 'required|string|max:255',
        ]);

        $requestsFile = storage_path('app/calibration_registration_requests.json');
        $requests = file_exists($requestsFile) ? json_decode(file_get_contents($requestsFile), true) : [];
        if (!is_array($requests)) $requests = [];

        $found = false;
        $matchedItem = null;
        $nowStr = now()->format('Y-m-d H:i:s');
        $externalInstitute = $validated['external_institute'] ?? ($request->input('external_institute') ?: '-');

        foreach ($requests as &$req) {
            if (($req['request_no'] ?? '') === $validated['request_no']) {
                $req['status'] = 'APPROVED';
                $req['status_label'] = 'อนุมัติแล้ว (Approved)';
                $req['equipment_id'] = $validated['equipment_id'];
                $req['calibration_frequency'] = $validated['calibration_frequency'];
                $req['calibration_location'] = $validated['calibration_location'];
                $req['external_institute'] = $externalInstitute;
                $req['approved_by'] = $validated['approved_by'];
                $req['approved_at'] = $nowStr;
                $req['approval_status'] = 'APPROVED';

                if (!isset($req['log_history']) || !is_array($req['log_history'])) {
                    $req['log_history'] = [];
                }
                $req['log_history'][] = [
                    'action' => 'APPROVED',
                    'action_label' => 'อนุมัติขึ้นทะเบียนและออกรหัสเครื่องมือ',
                    'by' => $validated['approved_by'],
                    'time' => now()->format('d/m/Y H:i น.'),
                    'note' => 'รหัสเครื่องมือวัดที่ออกให้: ' . $validated['equipment_id'] . ' ความถี่: ' . $validated['calibration_frequency'],
                ];

                $matchedItem = $req;
                $found = true;
                break;
            }
        }
        unset($req);

        if ($found) {
            file_put_contents($requestsFile, json_encode($requests, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

            // บันทึกอัปเดตลง MySQL Database (ตาราง calibration_requests)
            try {
                DB::table('calibration_requests')->where('request_no', $validated['request_no'])->update([
                    'equipment_id' => $validated['equipment_id'],
                    'calibration_frequency' => $validated['calibration_frequency'],
                    'calibration_location' => $validated['calibration_location'],
                    'status' => 'approved',
                    'status_label' => 'อนุมัติแล้ว (Approved)',
                    'action_by' => $validated['approved_by'],
                    'action_at' => $nowStr,
                    'part2_data' => json_encode([
                        'external_institute' => $externalInstitute,
                        'approved_by' => $validated['approved_by'],
                        'approved_at' => $nowStr,
                    ], JSON_UNESCAPED_UNICODE),
                    'updated_at' => now(),
                ]);
            } catch (\Throwable $e) {
                \Log::warning('DB update calibration_requests approvePart2 error: ' . $e->getMessage());
            }

            // สร้างสมุดประวัติเริ่มต้น (QF-QA-04 History Card) ให้อัตโนมัติ
            $historyFile = storage_path('app/calibration_equipment_history.json');
            $history = file_exists($historyFile) ? json_decode(file_get_contents($historyFile), true) : [];
            if (!is_array($history)) $history = [];

            $historyItem = [
                'equipment_id' => $validated['equipment_id'],
                'equipment_name' => $matchedItem['equipment_name'] ?? '-',
                'brand' => $matchedItem['brand'] ?? '-',
                'serial_number' => $matchedItem['serial_number'] ?? '-',
                'department' => $matchedItem['department'] ?? '-',
                'measurement_range' => $matchedItem['measurement_range'] ?? '-',
                'acceptable_error' => $matchedItem['acceptable_error'] ?? '-',
                'calibration_frequency' => $validated['calibration_frequency'],
                'calibration_location' => $validated['calibration_location'],
                'external_institute' => $externalInstitute,
                'attachment_path' => $matchedItem['attachment_path'] ?? null,
                'approved_by' => $validated['approved_by'],
                'approved_at' => $nowStr,
                'created_at' => $nowStr,
                'history_card_code' => 'QF-QA-04',
                'status' => 'ACTIVE',
            ];
            $history[] = $historyItem;
            file_put_contents($historyFile, json_encode($history, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

            // สร้างหรืออัปเดตใบรับรองในระบบ Master Certificate ทันที
            try {
                \App\Models\CalibrationCertificate::updateOrCreate(
                    ['equipment_id' => strtoupper(trim($validated['equipment_id']))],
                    [
                        'equipment_name' => $matchedItem['equipment_name'] ?? ('เครื่องมือวัด ' . $validated['equipment_id']),
                        'department' => $matchedItem['department'] ?? 'QA Lab',
                        'serial_number' => $matchedItem['serial_number'] ?? '-',
                        'certificate_no' => 'CER-' . date('Ymd') . '-' . substr(strtoupper(trim($validated['equipment_id'])), -3),
                        'calibration_date' => now()->format('Y-m-d'),
                        'due_date' => now()->addYear()->format('Y-m-d'),
                        'certificate_file' => null,
                        'status' => 'active',
                        'recorded_by' => $validated['approved_by'],
                        'notes' => 'อนุมัติขึ้นทะเบียนใหม่จากฟอร์ม QF-QA-02 (เลขที่คำขอ: ' . $validated['request_no'] . ')',
                    ]
                );
            } catch (\Exception $e) {
                \Log::warning('Auto create certificate on approve error: ' . $e->getMessage());
            }
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'อนุมัติคำขอขึ้นทะเบียนเครื่องมือวัดเรียบร้อยแล้ว! ออกรหัสควบคุม ' . $validated['equipment_id'] . ' และสร้างสมุดประวัติ (QF-QA-04) ให้อัตโนมัติแล้ว',
                'data' => $matchedItem,
            ]);
        }

        return redirect()->back()->with('success', 'อนุมัติขึ้นทะเบียนเครื่องมือวัด ' . ($matchedItem['equipment_name'] ?? '') . ' สำเร็จ! รหัสอุปกรณ์: ' . $validated['equipment_id']);
    }

    /**
     * 7.3 ตีกลับ/ปฏิเสธคำขอขึ้นทะเบียนให้ผู้ขอนำกลับไปแก้ไข (REJECTED FOR REVISION)
     */
    public function rejectRegistration(Request $request)
    {
        $validated = $request->validate([
            'request_no' => 'required|string',
            'reject_reason' => 'required|string|max:1000',
            'rejected_by' => 'nullable|string|max:255',
        ]);

        $requestsFile = storage_path('app/calibration_registration_requests.json');
        $requests = file_exists($requestsFile) ? json_decode(file_get_contents($requestsFile), true) : [];
        if (!is_array($requests)) $requests = [];

        $found = false;
        $matchedItem = null;
        $rejectedBy = $validated['rejected_by'] ?: (auth()->check() ? auth()->user()->name : 'เจ้าหน้าที่ควบคุมเครื่องมือ');

        foreach ($requests as &$req) {
            if (($req['request_no'] ?? '') === $validated['request_no']) {
                $req['status'] = 'REJECTED_FOR_REVISION';
                $req['status_label'] = 'ส่งกลับแก้ไข (Rejected for Revision)';
                $req['reject_reason'] = $validated['reject_reason'];
                $req['rejected_by'] = $rejectedBy;
                $req['rejected_at'] = now()->format('Y-m-d H:i:s');
                $req['edit_mode'] = true;

                if (!isset($req['log_history']) || !is_array($req['log_history'])) {
                    $req['log_history'] = [];
                }
                $req['log_history'][] = [
                    'action' => 'REJECTED_FOR_REVISION',
                    'action_label' => 'ตีกลับ/ส่งกลับแก้ไขเอกสาร',
                    'by' => $rejectedBy,
                    'time' => now()->format('d/m/Y H:i น.'),
                    'reason' => $validated['reject_reason'],
                ];

                $matchedItem = $req;
                $found = true;
                break;
            }
        }
        unset($req);

        if ($found) {
            file_put_contents($requestsFile, json_encode($requests, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

            // บันทึกอัปเดตลง MySQL Database (ตาราง calibration_requests)
            try {
                DB::table('calibration_requests')->where('request_no', $validated['request_no'])->update([
                    'status' => 'returned',
                    'status_label' => 'ส่งกลับแก้ไข (Rejected for Revision)',
                    'action_by' => $rejectedBy,
                    'action_at' => now(),
                    'action_comment' => $validated['reject_reason'],
                    'updated_at' => now(),
                ]);
            } catch (\Throwable $e) {
                \Log::warning('DB update calibration_requests rejectRegistration error: ' . $e->getMessage());
            }
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'ส่งกลับคำขอให้แก้ไข (REJECTED FOR REVISION) เรียบร้อยแล้ว ระบบเปิดสิทธิ์แก้ไขให้ผู้ยื่นคำขอแล้ว',
                'data' => $matchedItem,
            ]);
        }

        return redirect()->back()->with('success', 'ส่งกลับคำขอ ' . $validated['request_no'] . ' ให้แก้ไขเรียบร้อยแล้ว');
    }

    /**
     * 7.4 ผู้ขอยื่นส่งคำขอรอบใหม่หลังแก้ไขเรียบร้อย (Resubmit)
     */
    public function resubmitRegistration(Request $request)
    {
        $validated = $request->validate([
            'request_no' => 'required|string',
            'equipment_name' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'serial_number' => 'nullable|string|max:255',
            'department' => 'required|string|max:50',
            'measurement_range' => 'required|string|max:255',
            'acceptable_error' => 'required|string|max:255',
            'attachment_path' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:10240',
        ]);

        $requestsFile = storage_path('app/calibration_registration_requests.json');
        $requests = file_exists($requestsFile) ? json_decode(file_get_contents($requestsFile), true) : [];
        if (!is_array($requests)) $requests = [];

        $found = false;
        $matchedItem = null;

        foreach ($requests as &$req) {
            if (($req['request_no'] ?? '') === $validated['request_no']) {
                $req['equipment_name'] = $validated['equipment_name'];
                $req['brand'] = $validated['brand'];
                $req['category'] = $validated['category'] ?? '-';
                $req['serial_number'] = $validated['serial_number'] ?? '-';
                $req['department'] = $validated['department'];
                $req['measurement_range'] = $validated['measurement_range'];
                $req['acceptable_error'] = $validated['acceptable_error'];

                if ($request->hasFile('attachment_path')) {
                    $file = $request->file('attachment_path');
                    $ext = strtolower($file->getClientOriginalExtension());
                    $cleanBase = preg_replace('/[^a-zA-Z0-9_\-]/', '_', pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
                    $fileName = time() . '_' . uniqid() . '_' . $cleanBase . '.' . $ext;
                    $destinationPath = public_path('uploads/calibration');
                    if (!file_exists($destinationPath)) mkdir($destinationPath, 0755, true);
                    $file->move($destinationPath, $fileName);
                    $req['attachment_path'] = 'uploads/calibration/' . $fileName;
                }

                $req['status'] = 'PENDING_APPROVAL';
                $req['status_label'] = 'รอการอนุมัติ (ยื่นส่งใหม่หลังแก้ไข)';
                $req['edit_mode'] = false;
                $req['resubmitted_at'] = now()->format('Y-m-d H:i:s');

                if (!isset($req['log_history']) || !is_array($req['log_history'])) {
                    $req['log_history'] = [];
                }
                $req['log_history'][] = [
                    'action' => 'RESUBMITTED',
                    'action_label' => 'ผู้ขอยื่นแก้ไขข้อมูลและส่งคำขออีกครั้ง (Resubmit)',
                    'by' => $req['requested_by'] ?? 'ผู้ขอขึ้นทะเบียน',
                    'time' => now()->format('d/m/Y H:i น.'),
                    'note' => 'ส่งเอกสารฉบับแก้ไขกลับเข้าคิวตรวจสอบ',
                ];

                $matchedItem = $req;
                $found = true;
                break;
            }
        }
        unset($req);

        if ($found) {
            file_put_contents($requestsFile, json_encode($requests, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

            // บันทึกอัปเดตลง MySQL Database (ตาราง calibration_requests)
            try {
                $upData = [
                    'equipment_name' => $validated['equipment_name'],
                    'brand' => $validated['brand'],
                    'category' => $validated['category'] ?? '-',
                    'serial_number' => $validated['serial_number'] ?? '-',
                    'department' => $validated['department'],
                    'measurement_range' => $validated['measurement_range'],
                    'acceptable_error' => $validated['acceptable_error'],
                    'status' => 'pending',
                    'status_label' => 'รอดำเนินการอนุมัติ (ยื่นส่งใหม่หลังแก้ไข)',
                    'updated_at' => now(),
                ];
                if (!empty($matchedItem['attachment_path'])) {
                    $upData['attachment_path'] = $matchedItem['attachment_path'];
                }
                DB::table('calibration_requests')->where('request_no', $validated['request_no'])->update($upData);
            } catch (\Throwable $e) {
                \Log::warning('DB update calibration_requests resubmitRegistration error: ' . $e->getMessage());
            }
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'ส่งคำขอฉบับแก้ไข (Resubmit) เรียบร้อยแล้ว! คำขอวิ่งกลับไปที่คิวรอการตรวจสอบของผู้อนุมัติแล้ว',
                'data' => $matchedItem,
            ]);
        }

        return redirect()->back()->with('success', 'ส่งคำขอฉบับแก้ไข (Resubmit) สำเร็จ!');
    }

    /**
     * 7.5 บันทึกคำขอแจ้งส่งซ่อมเครื่องมือวัด (สำหรับผู้ใช้งานในหน้า Front End)
     */
    public function storeRepairRequest(Request $request)
    {
        if (!auth()->check() && !session()->has('user_name') && !session()->has('emp_code')) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'กรุณาเข้าสู่ระบบด้วยบัญชีพนักงานก่อนยื่นแจ้งส่งซ่อมเครื่องมือวัด'
                ], 401);
            }
            return redirect()->route('auth-login-basic')->with('error', 'กรุณาเข้าสู่ระบบก่อนยื่นคำขอ');
        }

        $validated = $request->validate([
            'equipment_id' => 'required|string|max:100',
            'equipment_name' => 'required|string|max:255',
            'brand' => 'nullable|string|max:255',
            'serial_number' => 'nullable|string|max:255',
            'department' => 'required|string|max:100',
            'urgency_level' => 'nullable|string|max:50',
            'damage_symptom' => 'required|string|max:2000',
            'attachment_path' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:10240',
            'requested_by' => 'required|string|max:255',
            'contact_tel' => 'nullable|string|max:100',
        ]);

        $filePath = null;
        if ($request->hasFile('attachment_path')) {
            $file = $request->file('attachment_path');
            $ext = strtolower($file->getClientOriginalExtension());
            $cleanBase = preg_replace('/[^a-zA-Z0-9_\-]/', '_', pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
            $fileName = 'repair_' . time() . '_' . uniqid() . '_' . $cleanBase . '.' . $ext;
            $destinationPath = public_path('uploads/calibration/repair');
            if (!file_exists($destinationPath)) mkdir($destinationPath, 0755, true);
            $file->move($destinationPath, $fileName);
            $filePath = 'uploads/calibration/repair/' . $fileName;
        }

        $repairFile = storage_path('app/calibration_repair_requests.json');
        $requests = file_exists($repairFile) ? json_decode(file_get_contents($repairFile), true) : [];
        if (!is_array($requests)) $requests = [];

        $newId = count($requests) > 0 ? (max(array_column($requests, 'id') ?: [0]) + 1) : 1;
        $reqNo = 'REQ-REP-' . date('Ymd') . '-' . str_pad($newId, 3, '0', STR_PAD_LEFT);

        $newItem = [
            'id' => $newId,
            'request_no' => $reqNo,
            'type' => 'repair',
            'equipment_id' => $validated['equipment_id'],
            'equipment_name' => $validated['equipment_name'],
            'brand' => $validated['brand'] ?? '-',
            'serial_number' => $validated['serial_number'] ?? '-',
            'department' => $validated['department'],
            'urgency_level' => $validated['urgency_level'] ?? 'ปกติ',
            'damage_symptom' => $validated['damage_symptom'],
            'attachment_path' => $filePath,
            'requested_by' => $validated['requested_by'],
            'contact_tel' => $validated['contact_tel'] ?? '-',
            'created_at' => now()->format('Y-m-d H:i:s'),
            'status' => 'pending',
            'status_label' => 'รอผู้ควบคุมอนุมัติ (Pending Approval)',
        ];

        // บันทึกลง MySQL Database (ตาราง calibration_requests)
        try {
            DB::table('calibration_requests')->insert([
                'request_no' => $reqNo,
                'type' => 'repair',
                'equipment_id' => $validated['equipment_id'],
                'equipment_name' => $validated['equipment_name'],
                'brand' => $validated['brand'] ?? '-',
                'serial_number' => $validated['serial_number'] ?? '-',
                'department' => $validated['department'],
                'urgency_level' => $validated['urgency_level'] ?? 'ปกติ',
                'damage_symptom' => $validated['damage_symptom'],
                'attachment_path' => $filePath,
                'requested_by' => $validated['requested_by'],
                'contact_tel' => $validated['contact_tel'] ?? '-',
                'status' => 'pending',
                'status_label' => 'รอผู้ควบคุมอนุมัติ (Pending Approval)',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (\Throwable $e) {
            \Log::warning('DB insert calibration_requests repair error: ' . $e->getMessage());
        }

        array_unshift($requests, $newItem);
        file_put_contents($repairFile, json_encode($requests, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'ส่งเรื่องแจ้งส่งซ่อมเครื่องมือวัดเรียบร้อยแล้ว! เลขที่คำขอ: ' . $reqNo . ' เรื่องถูกส่งไปยังศูนย์อนุมัติคำขอแล้ว',
                'data' => $newItem,
            ]);
        }

        return redirect()->back()->with('success', 'ส่งเรื่องแจ้งส่งซ่อมเครื่องมือวัดสำเร็จ! เลขที่คำขอ: ' . $reqNo);
    }

    /**
     * 7.6 บันทึกคำขอขอยกเลิกใช้งาน/ปลดระวางเครื่องมือวัด (สำหรับผู้ใช้งานในหน้า Front End)
     */
    public function storeCancellationRequest(Request $request)
    {
        if (!auth()->check() && !session()->has('user_name') && !session()->has('emp_code')) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'กรุณาเข้าสู่ระบบด้วยบัญชีพนักงานก่อนยื่นขอยกเลิกใช้งานเครื่องมือวัด'
                ], 401);
            }
            return redirect()->route('auth-login-basic')->with('error', 'กรุณาเข้าสู่ระบบก่อนยื่นคำขอ');
        }

        $validated = $request->validate([
            'equipment_id' => 'required|string|max:100',
            'equipment_name' => 'required|string|max:255',
            'brand' => 'nullable|string|max:255',
            'serial_number' => 'nullable|string|max:255',
            'department' => 'required|string|max:100',
            'cancel_reason' => 'required|string|max:255',
            'reason_detail' => 'nullable|string|max:2000',
            'attachment_path' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:10240',
            'requested_by' => 'required|string|max:255',
        ]);

        $filePath = null;
        if ($request->hasFile('attachment_path')) {
            $file = $request->file('attachment_path');
            $ext = strtolower($file->getClientOriginalExtension());
            $cleanBase = preg_replace('/[^a-zA-Z0-9_\-]/', '_', pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
            $fileName = 'cancel_' . time() . '_' . uniqid() . '_' . $cleanBase . '.' . $ext;
            $destinationPath = public_path('uploads/calibration/cancellation');
            if (!file_exists($destinationPath)) mkdir($destinationPath, 0755, true);
            $file->move($destinationPath, $fileName);
            $filePath = 'uploads/calibration/cancellation/' . $fileName;
        }

        $cancelFile = storage_path('app/calibration_cancellation_requests.json');
        $requests = file_exists($cancelFile) ? json_decode(file_get_contents($cancelFile), true) : [];
        if (!is_array($requests)) $requests = [];

        $newId = count($requests) > 0 ? (max(array_column($requests, 'id') ?: [0]) + 1) : 1;
        $reqNo = 'REQ-CAN-' . date('Ymd') . '-' . str_pad($newId, 3, '0', STR_PAD_LEFT);

        $newItem = [
            'id' => $newId,
            'request_no' => $reqNo,
            'type' => 'cancellation',
            'equipment_id' => $validated['equipment_id'],
            'equipment_name' => $validated['equipment_name'],
            'brand' => $validated['brand'] ?? '-',
            'serial_number' => $validated['serial_number'] ?? '-',
            'department' => $validated['department'],
            'cancel_reason' => $validated['cancel_reason'],
            'reason_detail' => $validated['reason_detail'] ?? '-',
            'attachment_path' => $filePath,
            'requested_by' => $validated['requested_by'],
            'created_at' => now()->format('Y-m-d H:i:s'),
            'status' => 'pending',
            'status_label' => 'รอผู้ควบคุมอนุมัติ (Pending Approval)',
        ];

        // บันทึกลง MySQL Database (ตาราง calibration_requests)
        try {
            DB::table('calibration_requests')->insert([
                'request_no' => $reqNo,
                'type' => 'cancellation',
                'equipment_id' => $validated['equipment_id'],
                'equipment_name' => $validated['equipment_name'],
                'brand' => $validated['brand'] ?? '-',
                'serial_number' => $validated['serial_number'] ?? '-',
                'department' => $validated['department'],
                'cancel_reason' => $validated['cancel_reason'],
                'reason_detail' => $validated['reason_detail'] ?? '-',
                'attachment_path' => $filePath,
                'requested_by' => $validated['requested_by'],
                'contact_tel' => $request->input('contact_tel', '-'),
                'status' => 'pending',
                'status_label' => 'รอผู้ควบคุมอนุมัติ (Pending Approval)',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (\Throwable $e) {
            \Log::warning('DB insert calibration_requests cancellation error: ' . $e->getMessage());
        }

        array_unshift($requests, $newItem);
        file_put_contents($cancelFile, json_encode($requests, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'ส่งเรื่องขอยกเลิกใช้งาน/ปลดระวางเครื่องมือวัดเรียบร้อยแล้ว! เลขที่คำขอ: ' . $reqNo . ' เรื่องถูกส่งไปยังศูนย์อนุมัติคำขอแล้ว',
                'data' => $newItem,
            ]);
        }

        return redirect()->back()->with('success', 'ส่งเรื่องขอยกเลิกใช้งานเครื่องมือวัดสำเร็จ! เลขที่คำขอ: ' . $reqNo);
    }

    /**
     * 7.7 พิจารณาอนุมัติแบบฟอร์ม QF-QA-05 แจ้งส่งซ่อม/แจ้งยกเลิกเครื่องมือวัด (ส่วนที่ 2 และ ส่วนที่ 3)
     */
    public function approveQFQA05(Request $request)
    {
        $validated = $request->validate([
            'request_no' => 'required|string',
            'request_type' => 'nullable|string',
            'equipment_id' => 'nullable|string',
            'controller_decision' => 'required|string',
            'controller_remarks' => 'nullable|string',
            'repair_method' => 'nullable|string',
            'external_institute' => 'nullable|string',
            'verification_result' => 'nullable|string',
            'controller_name' => 'required|string',
            'controller_approved_at' => 'nullable|string',
            'manager_decision' => 'required|string',
            'manager_remarks' => 'nullable|string',
            'manager_name' => 'nullable|string',
            'manager_approved_at' => 'nullable|string',
        ]);

        $reqNo = $validated['request_no'];
        $isRepair = str_contains($reqNo, 'REP') || ($validated['request_type'] ?? '') === 'repair';
        $targetFile = $isRepair 
            ? storage_path('app/calibration_repair_requests.json') 
            : storage_path('app/calibration_cancellation_requests.json');

        $requests = file_exists($targetFile) ? json_decode(file_get_contents($targetFile), true) : [];
        if (!is_array($requests)) $requests = [];

        $found = false;
        $matchedItem = null;
        $nowStr = now()->format('Y-m-d H:i:s');
        $isReject = ($validated['controller_decision'] === 'ไม่อนุมัติ/ส่งกลับแก้ไข') || ($validated['manager_decision'] === 'ไม่อนุมัติ/ส่งกลับแก้ไข');
        $isDecommission = ($validated['controller_decision'] === 'อนุมัติการยกเลิกใช้งาน') || ($validated['manager_decision'] === 'อนุมัติการยกเลิกใช้งาน') || (!$isRepair && !$isReject);

        foreach ($requests as &$req) {
            if (($req['request_no'] ?? '') === $reqNo) {
                $req['qf_qa_05'] = [
                    'controller_decision' => $validated['controller_decision'],
                    'controller_remarks' => $validated['controller_remarks'] ?? '-',
                    'repair_method' => $validated['repair_method'] ?? 'ซ่อมแซมเอง (Internal)',
                    'external_institute' => !empty($validated['external_institute']) ? $validated['external_institute'] : '-',
                    'verification_result' => $validated['verification_result'] ?? 'รอการซ่อมเสร็จ',
                    'controller_name' => $validated['controller_name'],
                    'controller_approved_at' => $nowStr,
                    'manager_decision' => $validated['manager_decision'],
                    'manager_remarks' => $validated['manager_remarks'] ?? '-',
                    'manager_name' => $validated['manager_name'] ?? 'ผู้จัดการฝ่าย QA',
                    'manager_approved_at' => $nowStr,
                ];

                if ($isReject) {
                    $req['status'] = 'REJECTED_FOR_REVISION';
                    $req['status_label'] = 'ส่งกลับแก้ไข (Rejected for Revision)';
                    $req['reject_reason'] = $validated['controller_remarks'] ?: 'ชำรุดไม่คุ้มค่าซ่อม แนะนำให้ยื่นเรื่องขอยกเลิกใช้งาน';
                    $req['edit_mode'] = true;
                } elseif ($isDecommission) {
                    $req['status'] = 'APPROVED_DECOMMISSION';
                    $req['status_label'] = 'อนุมัติยกเลิกใช้งานแล้ว (Decommissioned)';
                } else {
                    $req['status'] = 'APPROVED_REPAIR';
                    $req['status_label'] = 'อนุมัติส่งซ่อมแล้ว (REPAIR)';
                }

                if (!isset($req['log_history']) || !is_array($req['log_history'])) {
                    $req['log_history'] = [];
                }
                $req['log_history'][] = [
                    'action' => $req['status'],
                    'action_label' => 'พิจารณาอนุมัติแบบฟอร์ม QF-QA-05',
                    'controller' => $validated['controller_name'],
                    'manager' => $validated['manager_name'] ?? '-',
                    'decision' => $validated['controller_decision'],
                    'time' => now()->format('d/m/Y H:i น.'),
                    'remarks' => $validated['controller_remarks'] ?? '-',
                ];

                $matchedItem = $req;
                $found = true;
                break;
            }
        }
        unset($req);

        if ($found) {
            file_put_contents($targetFile, json_encode($requests, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

            // บันทึกอัปเดตลง MySQL Database (ตาราง calibration_requests)
            try {
                $dbStatus = $isReject ? 'rejected' : 'approved';
                $dbStatusLabel = $isReject ? 'ปฏิเสธคำขอ (Rejected)' : ($isDecommission ? 'อนุมัติยกเลิกใช้งานแล้ว (Decommissioned)' : 'อนุมัติส่งซ่อมแล้ว (Approved)');
                DB::table('calibration_requests')->where('request_no', $reqNo)->update([
                    'status' => $dbStatus,
                    'status_label' => $dbStatusLabel,
                    'action_by' => $validated['controller_name'],
                    'action_at' => $nowStr,
                    'action_comment' => $validated['controller_remarks'] ?? ($validated['manager_remarks'] ?? null),
                    'part2_data' => json_encode($validated, JSON_UNESCAPED_UNICODE),
                    'updated_at' => now(),
                ]);

                // หากเป็นการยกเลิกที่ได้รับอนุมัติ ให้ปรับสถานะเครื่องมือใน calibration_certificates เป็น scrapped
                if ($isDecommission && !$isReject && !empty($validated['equipment_id'])) {
                    DB::table('calibration_certificates')
                        ->where('equipment_id', $validated['equipment_id'])
                        ->update(['status' => 'scrapped']);
                }
            } catch (\Throwable $e) {
                \Log::warning('DB update calibration_requests approveQFQA05 error: ' . $e->getMessage());
            }

            // บันทึกลงสมุดประวัติ (QF-QA-04) และคลังประวัติยกเลิก (Archive)
            $eqId = $matchedItem['equipment_id'] ?? ($validated['equipment_id'] ?? '-');
            $historyFile = storage_path('app/calibration_equipment_history.json');
            $history = file_exists($historyFile) ? json_decode(file_get_contents($historyFile), true) : [];
            if (!is_array($history)) $history = [];

            if ($isDecommission && !$isReject) {
                // 1. บันทึกลงแฟ้มประวัติยกเลิก (Archive) ทันที
                $archiveFile = storage_path('app/calibration_archive_records.json');
                $archives = file_exists($archiveFile) ? json_decode(file_get_contents($archiveFile), true) : [];
                if (!is_array($archives)) $archives = [];

                $archiveRecord = [
                    'equipment_id' => $eqId,
                    'equipment_name' => $matchedItem['equipment_name'] ?? '-',
                    'brand' => $matchedItem['brand'] ?? '-',
                    'serial_number' => $matchedItem['serial_number'] ?? '-',
                    'department' => $matchedItem['department'] ?? '-',
                    'decommission_date' => now()->format('d M Y'),
                    'cancel_reason' => $matchedItem['cancel_reason'] ?? ($validated['controller_remarks'] ?: 'ปลดระวาง/ชำรุดไม่คุ้มซ่อม'),
                    'approved_by' => $validated['manager_name'] ?: $validated['controller_name'],
                    'approved_at' => $nowStr,
                    'form_ref' => 'QF-QA-05 / QF-QA-04',
                ];
                array_unshift($archives, $archiveRecord);
                file_put_contents($archiveFile, json_encode($archives, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

                // 2. ปรับสถานะใน History Card เป็น DECOMMISSIONED
                foreach ($history as &$h) {
                    if (($h['equipment_id'] ?? '') === $eqId) {
                        $h['status'] = 'DECOMMISSIONED';
                        $h['decommission_reason'] = $archiveRecord['cancel_reason'];
                        $h['decommission_at'] = $nowStr;
                    }
                }
                unset($h);
                file_put_contents($historyFile, json_encode($history, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            } elseif (!$isReject) {
                // กรณีอนุมัติส่งซ่อม -> บันทึกประวัติการส่งซ่อมลง QF-QA-04
                $foundHist = false;
                foreach ($history as &$h) {
                    if (($h['equipment_id'] ?? '') === $eqId) {
                        $h['status'] = 'REPAIR';
                        if (!isset($h['repair_records']) || !is_array($h['repair_records'])) {
                            $h['repair_records'] = [];
                        }
                        $h['repair_records'][] = [
                            'request_no' => $reqNo,
                            'repair_method' => $validated['repair_method'] ?? 'ซ่อมแซมเอง (Internal)',
                            'external_institute' => !empty($validated['external_institute']) ? $validated['external_institute'] : '-',
                            'damage_symptom' => $matchedItem['damage_symptom'] ?? '-',
                            'controller_name' => $validated['controller_name'],
                            'approved_at' => $nowStr,
                            'verification_result' => $validated['verification_result'] ?? 'รอการซ่อมเสร็จ',
                        ];
                        $foundHist = true;
                        break;
                    }
                }
                unset($h);
                if ($foundHist) {
                    file_put_contents($historyFile, json_encode($history, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
                }
            }
        }

        $message = $isReject 
            ? 'ตีกลับคำขอ ' . $reqNo . ' เรียบร้อยแล้ว (ระบบเปิดสิทธิ์แก้ไขให้ผู้แจ้ง)' 
            : ($isDecommission 
                ? 'อนุมัติการยกเลิกใช้งานเรียบร้อยแล้ว! ถอนเครื่องมือออกจากทะเบียนและย้ายเข้าแฟ้มประวัติยกเลิก (Archive) อัตโนมัติทันที' 
                : 'อนุมัติการแจ้งส่งซ่อม (QF-QA-05) เรียบร้อยแล้ว! ปรับสถานะเป็น REPAIR และบันทึกลงสมุดประวัติ (QF-QA-04) แล้ว');

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => $matchedItem,
            ]);
        }

        return redirect()->back()->with('success', $message);
    }

    /**
     * 10. หน้าแสดงรายละเอียดเครื่องมือวัดและประวัติการสอบเทียบ (Equipment & Calibration Detail Page)
     */
    public function equipmentDetail(Request $request, $id)
    {
        $id = trim($id);
        
        // 1. ค้นหาข้อมูลจริงจากตารางฐานข้อมูล calibration_requests
        try {
            $dbReq = DB::table('calibration_requests')
                ->where('request_no', $id)
                ->orWhere('equipment_id', $id)
                ->first();
            if ($dbReq) {
                $equipment = (array) $dbReq;
                $matchedRequest = $equipment;
                if (!empty($equipment['part2_data']) && is_string($equipment['part2_data'])) {
                    $p2 = json_decode($equipment['part2_data'], true);
                    if (is_array($p2)) $equipment = array_merge($equipment, $p2);
                }
            }
        } catch (\Throwable $e) {}

        // 2. ดึงข้อมูลจาก storage/app/calibration_equipment_history.json
        $historyFile = storage_path('app/calibration_equipment_history.json');
        $historyItems = file_exists($historyFile) ? json_decode(file_get_contents($historyFile), true) : [];
        if (!is_array($historyItems)) $historyItems = [];

        // 3. ดึงข้อมูลจาก storage/app/calibration_registration_requests.json
        $requestsFile = storage_path('app/calibration_registration_requests.json');
        $requests = file_exists($requestsFile) ? json_decode(file_get_contents($requestsFile), true) : [];
        if (!is_array($requests)) $requests = [];

        // ค้นหาอุปกรณ์เป้าหมาย (หากยังไม่พบจาก DB)
        if (!$equipment) {
            foreach ($historyItems as $item) {
                if (($item['equipment_id'] ?? '') === $id || ($item['id'] ?? '') == $id || ($item['serial_number'] ?? '') === $id) {
                    $equipment = $item;
                    break;
                }
            }
        }

        if (!$equipment) {
            foreach ($requests as $req) {
                if (($req['request_no'] ?? '') === $id || ($req['id'] ?? '') == $id || ($req['equipment_id'] ?? '') === $id) {
                    $matchedRequest = $req;
                    $equipment = $req;
                    break;
                }
            }
        }

        // ถ้าไม่พบ ให้สร้าง Mock Fallback เพื่อป้องกันหน้าจอพัง
        if (!$equipment) {
            $equipment = [
                'equipment_id' => str_starts_with($id, 'REQ-') ? 'ยังไม่กำหนดรหัส' : $id,
                'request_no' => str_starts_with($id, 'REQ-') ? $id : 'REQ-REG-2026-001',
                'equipment_name' => 'เครื่องมือวัดมาตรฐาน QMES',
                'brand' => 'Mitutoyo / Fluke',
                'serial_number' => 'SN-' . strtoupper(substr(md5($id), 0, 8)),
                'department' => 'QA / QC',
                'custodian' => 'เจ้าหน้าที่ควบคุมเครื่องมือวัด',
                'category' => 'Dimension / Electrical',
                'measurement_range' => '0 - 150 mm / 0 - 1000V',
                'acceptable_error' => '± 0.02 mm / ± 1% FS',
                'calibration_frequency' => '1 ปี',
                'calibration_location' => 'ภายนอก (External NIMT)',
                'status' => 'ACTIVE',
                'status_label' => 'ใช้งานปกติ (In-Cal)',
                'cal_date' => now()->format('d M Y'),
                'due_date' => now()->addYear()->format('d M Y'),
                'history_records' => []
            ];
        }

        // ตรวจสอบสถานะการเชื่อมต่อกับคำขอ
        if ($matchedRequest && empty($equipment['request_no'])) {
            $equipment['request_no'] = $matchedRequest['request_no'];
        }

        // ดึงใบรับรอง Certificate จากฐานข้อมูล (ถ้ามี)
        $certificates = [];
        try {
            if (class_exists('\App\Models\CalibrationCertificate')) {
                $eqId = $equipment['equipment_id'] ?? $id;
                $certificates = \App\Models\CalibrationCertificate::where('equipment_id', $eqId)
                    ->orWhere('cert_number', $id)
                    ->get();
            }
        } catch (\Exception $e) {
            $certificates = [];
        }

        return view('content.calibration.detail', compact('equipment', 'matchedRequest', 'certificates'));
    }
}
