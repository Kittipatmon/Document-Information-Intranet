<?php

namespace App\Http\Controllers\pages;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\WebsiteAnalyticsService;
use App\Services\ActiveSessionService;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminAnalyticsController extends Controller
{
    /**
     * หน้าจอ "สถิติและวิเคราะห์การใช้งานเว็บไซต์ (Website Analytics & Active Monitoring)" ฝั่งหลังบ้าน (Backend)
     */
    public function index(Request $request)
    {
        $selectedMonth = $request->query('month', now()->format('Y-m'));
        $analytics = WebsiteAnalyticsService::getAnalyticsSummary($selectedMonth);

        // ดึงรายการเดือนที่มีข้อมูลสำหรับการเลือกตัวกรอง
        $availableMonths = [];
        foreach ($analytics['monthly_trends'] as $m) {
            $availableMonths[$m['month_key']] = $m['month_label'];
        }

        return view('content.admin.website-analytics', compact('analytics', 'selectedMonth', 'availableMonths'));
    }

    /**
     * ส่งออกรายงานสถิติการใช้งานเว็บไซต์เป็นไฟล์ CSV
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $selectedMonth = $request->query('month', now()->format('Y-m'));
        $analytics = WebsiteAnalyticsService::getAnalyticsSummary($selectedMonth);

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"kumwell_website_analytics_{$selectedMonth}.csv\"",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        return response()->stream(function () use ($analytics, $selectedMonth) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM

            // 1. หัวเรื่องสรุปภาพรวม
            fputcsv($handle, ['รายงานสถิติและอัตราการใช้งานเว็บไซต์ QMES Intranet']);
            fputcsv($handle, ['รอบเดือน', $analytics['current_month_label']]);
            fputcsv($handle, ['จำนวนผู้ใช้งานทั้งหมดในระบบ (คน)', $analytics['total_registered_users']]);
            fputcsv($handle, ['ผู้ใช้งานที่มีการใช้งานจริงในเดือนนี้ (คน)', $analytics['monthly_active_users']]);
            fputcsv($handle, ['อัตราการใช้งานประจำเดือน (Active Rate %)', $analytics['monthly_active_rate'] . '%']);
            fputcsv($handle, ['ผู้ใช้งานที่กำลัง Online ขณะนี้ (คน)', $analytics['online_now_count']]);
            fputcsv($handle, ['จำนวนครั้งการเข้าชมทั้งหมดในเดือนนี้ (Page Views)', $analytics['monthly_total_views']]);
            fputcsv($handle, []);

            // 2. อันดับหน้าเว็บที่มีการเข้าชมมากที่สุด
            fputcsv($handle, ['--- อันดับหน้าเว็บที่มีการเข้าชมมากที่สุด (Most Visited Pages) ---']);
            fputcsv($handle, ['อันดับ', 'ชื่อหน้าจอ / โมดูล', 'URL Path', 'หมวดหมู่', 'จำนวนครั้งที่เข้าชม (Views)', 'ผู้เข้าชมไม่ซ้ำ (Unique Users)', 'สัดส่วนการเข้าชม (%)', 'เข้าชมล่าสุด']);

            $rank = 1;
            foreach ($analytics['top_pages'] as $page) {
                fputcsv($handle, [
                    $rank++,
                    $page['title'],
                    $page['path'],
                    $page['category'],
                    $page['total_views'],
                    $page['unique_users'],
                    $page['share_percent'] . '%',
                    $page['last_visited_at'],
                ]);
            }
            fputcsv($handle, []);

            // 3. แนวโน้มรายเดือนย้อนหลัง
            fputcsv($handle, ['--- แนวโน้มอัตราการใช้งานรายเดือนย้อนหลัง (Monthly Active Trend) ---']);
            fputcsv($handle, ['เดือน', 'ผู้ใช้งาน Active (คน)', 'อัตราส่วนการใช้งาน (%)', 'ยอดเข้าชมรวม (Views)']);
            foreach ($analytics['monthly_trends'] as $trend) {
                fputcsv($handle, [
                    $trend['month_label'],
                    $trend['active_users'],
                    $trend['active_rate'] . '%',
                    $trend['total_views'],
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }
}
