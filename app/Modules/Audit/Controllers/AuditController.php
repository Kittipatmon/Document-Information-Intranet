<?php

namespace App\Modules\Audit\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Audit\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AuditController extends Controller
{
    protected AuditService $auditService;

    public function __construct(AuditService $auditService)
    {
        $this->auditService = $auditService;
    }

    public function index(Request $request)
    {
        // 1. Run automatic retention & archive check
        $autoCheck = $this->auditService->checkAndRunAutomatedTasks();
        $autoStatus = $this->auditService->getAutoStatus();

        // 2. Fetch logs and archives
        $filters = $request->only(['action', 'module', 'search', 'from_date', 'to_date']);
        $logs = $this->auditService->getLogs($filters);
        $archives = $this->auditService->getArchivesList();

        $stats = [
            'total_logs'       => count($logs),
            'monthly_archives' => count(array_filter($archives, fn($a) => str_contains($a['type'], 'Monthly'))),
            'yearly_archives'  => count(array_filter($archives, fn($a) => str_contains($a['type'], 'Yearly'))),
            'retention_policy' => '5 ปี (ISO 9001 / IATF 16949)',
            'auto_status'      => 'เปิดใช้งานอัตโนมัติ (Active)',
        ];

        return view('content.admin.audit-log', compact('logs', 'archives', 'stats', 'filters', 'autoStatus', 'autoCheck'));
    }

    public function archive(Request $request)
    {
        $type = $request->input('type', 'month');
        $period = $request->input('period');

        if ($type === 'year') {
            $result = $this->auditService->archiveYearlyLogs($period);
        } else {
            $result = $this->auditService->archiveMonthlyLogs($period);
        }

        return redirect()->route('admin-audit-log', ['tab' => 'archives'])
            ->with('success', $result['message']);
    }

    public function purge()
    {
        $result = $this->auditService->purgeOldArchives(5);
        return redirect()->route('admin-audit-log', ['tab' => 'archives'])
            ->with('success', $result['message']);
    }

    public function download(string $type, string $filename)
    {
        $baseFolder = $type === 'yearly' ? 'yearly' : 'monthly';
        $filePath = storage_path("app/audit_archives/{$baseFolder}/{$filename}");

        if (!File::exists($filePath)) {
            return redirect()->back()->with('error', 'ไม่พบไฟล์ Archive ที่ระบุ');
        }

        return response()->download($filePath, $filename, [
            'Content-Type' => 'application/zip',
        ]);
    }

    public function detail($id)
    {
        $log = $this->auditService->findById($id);
        if (!$log) {
            return response()->json(['error' => 'Log record not found'], 404);
        }
        return response()->json($log);
    }

    public function export(Request $request)
    {
        return response()->json([
            'message' => 'Audit log CSV export generated successfully (Mock Mode)',
            'count' => count($this->auditService->getLogs()),
        ]);
    }
}
