<?php

namespace App\Modules\Distribution\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Distribution\Services\DistributionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DistributionController extends Controller
{
    protected DistributionService $distributionService;

    public function __construct(DistributionService $distributionService)
    {
        $this->distributionService = $distributionService;
    }

    /**
     * หน้าดูข้อมูลแจกจ่ายเอกสารและติดตามการรับทราบ (Document Distribution & Acknowledgment)
     */
    public function index(Request $request)
    {
        $items = $this->distributionService->getDistributionList();
        $stats = $this->distributionService->getStats();
        $myPending = $this->distributionService->getMyPendingAcknowledgments();
        $myAcknowledged = $this->distributionService->getMyAcknowledgedList();
        $auditorDocs = $this->distributionService->getAuditorDocuments();
        $requestedRole = $request->query('role');
        $activeTab = $request->query('tab', ($requestedRole === 'auditor' ? 'my-pending' : 'all'));
        if ($activeTab === 'auditor') {
            $activeTab = 'my-pending';
        }

        // รายการประเภทเอกสาร AAA ที่มีในระบบสำหรับตัวกรอง
        $docTypes = [
            'ALL' => 'ทั้งหมด (All Types)',
            'QP'  => 'QP - ระเบียบปฏิบัติงาน (Quality Procedure)',
            'PR'  => 'PR - ระเบียบปฏิบัติการ (Procedure)',
            'WI'  => 'WI - วิธีปฏิบัติงาน (Work Instruction)',
            'QF'  => 'QF - แบบฟอร์มบันทึกคุณภาพ (Quality Form)',
            'SS'  => 'SS - มาตรฐานระบบ (System Standard)',
            'DWG' => 'DWG - แบบทางวิศวกรรม (Engineering Drawing)',
            'IM'  => 'IM - คู่มือการติดตั้ง (Installation Manual)',
            'PSD' => 'PSD - ข้อมูลจำเพาะผลิตภัณฑ์ (Product Spec)',
        ];

        // รายการแผนก BBB ที่มีในระบบสำหรับตัวกรอง
        $departments = [
            'ALL' => 'ทุกแผนก (All Departments)',
            'GM'  => 'GM - แผนกแม่พิมพ์กราไฟต์',
            'GR'  => 'GR - ฝ่ายแท่งกราวด์',
            'LPS1'=> 'LPS1 - ฝ่ายผลิตและวางแผน LPS',
            'LPS2'=> 'LPS2 - ฝ่ายวิศวกรรมและประกันคุณภาพ LPS',
            'ACC' => 'ACC - แผนกบัญชีและการเงิน',
            'ICT' => 'ICT - ฝ่ายเทคโนโลยีสารสนเทศและการสื่อสาร',
            'QA'  => 'QA - ฝ่ายประกันและควบคุมคุณภาพ',
            'AUDIT' => 'AUDIT - คณะผู้ตรวจประเมินคุณภาพ (Quality Auditor)',
            'MP'  => 'MP - ฝ่ายผลิตชิ้นงานและแม่พิมพ์',
            'CC'  => 'CC - ฝ่ายควบคุมต้นทุน',
            'PUR' => 'PUR - ฝ่ายจัดซื้อและคลังสินค้า',
            'MN'  => 'MN - ฝ่ายซ่อมบำรุงและโรงงาน',
            'ES'  => 'ES - ฝ่ายวิศวกรรมโซลูชัน',
            'SS'  => 'SS - ฝ่ายระบบโซลูชัน',
            'DCC' => 'DCC - ศูนย์ควบคุมเอกสารข้อมูลสารสนเทศ',
        ];

        $userEmpCode = Auth::check() ? Auth::user()->emp_code : '11668';
        $userName = Auth::check() ? Auth::user()->name : 'กิตติพัฒน์ มานุช';

        return view('content.front.document-distribution', compact(
            'items',
            'stats',
            'myPending',
            'myAcknowledged',
            'auditorDocs',
            'activeTab',
            'docTypes',
            'departments',
            'userEmpCode',
            'userName'
        ));
    }

    /**
     * สำหรับเข้าถึงจาก Route Backend (/distribution/list)
     */
    public function list(Request $request)
    {
        return $this->index($request);
    }

    /**
     * กดยืนยันรับทราบเอกสาร (Requirement 3: ผู้รับการแจกจ่ายต้องทำการกดรับทราบทุกคน)
     */
    public function acknowledge(Request $request, $id)
    {
        $remarks = $request->input('remarks', 'รับทราบและทำความเข้าใจเนื้อหาเอกสารเรียบร้อยแล้ว');
        $empCode = Auth::check() ? Auth::user()->emp_code : '11668';
        $userName = Auth::check() ? Auth::user()->name : 'กิตติพัฒน์ มานุช';

        $updated = $this->distributionService->acknowledge($id, $empCode, $userName, $remarks);

        if (!$updated) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => 'ไม่พบข้อมูลเอกสารการแจกจ่าย'], 404);
            }
            return redirect()->back()->with('error', 'ไม่พบข้อมูลเอกสารการแจกจ่าย');
        }

        $msg = "บันทึกการรับทราบเอกสาร {$updated['structured_name']} สำเร็จเรียบร้อยแล้ว";

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $msg,
                'document' => $updated,
            ]);
        }

        return redirect()->back()->with('success', $msg);
    }

    /**
     * ดึงข้อมูลผู้รับการแจกจ่ายสำหรับแสดงใน Modal รายละเอียด
     */
    public function getRecipients(Request $request, $id)
    {
        $list = $this->distributionService->getDistributionList();
        $target = null;
        foreach ($list as $item) {
            if ($item['id'] == $id || ($item['document_code'] ?? '') == $id) {
                $target = $item;
                break;
            }
        }

        if (!$target) {
            return response()->json(['success' => false, 'message' => 'ไม่พบเอกสาร'], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $target
        ]);
    }

    /**
     * ส่งแจ้งเตือนซ้ำ (Resend Reminder Notification)
     */
    public function resendReminder(Request $request, $id)
    {
        if (!Auth::check()) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => 'กรุณาเข้าสู่ระบบก่อนดำเนินการส่งอีเมลแจ้งเตือนซ้ำ'], 401);
            }
            return redirect()->route('login')->with('error', 'กรุณาเข้าสู่ระบบก่อนดำเนินการส่งอีเมลแจ้งเตือนซ้ำ');
        }

        $empCode = $request->input('emp_code', null);
        $result = $this->distributionService->resendReminder($id, $empCode);

        $msg = "ส่งอีเมลแจ้งเตือนซ้ำไปยังผู้ที่ยังไม่ได้กดรับทราบเรียบร้อยแล้ว ({$result['sent_count']} คน)";

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $msg,
                'sent_count' => $result['sent_count']
            ]);
        }

        return redirect()->back()->with('success', $msg);
    }

    public function pendingAck()
    {
        return redirect()->route('front-document-distribution', ['tab' => 'my-pending']);
    }

    public function acknowledged()
    {
        return redirect()->route('front-document-distribution', ['tab' => 'my-history']);
    }

    public function history()
    {
        return redirect()->route('front-document-distribution');
    }
}
