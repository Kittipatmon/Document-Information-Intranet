<?php

namespace App\Modules\Approval\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ApprovalService
{
    /**
     * ดึงรายการคำขอรออนุมัติจากฐานข้อมูล MySQL (dar_requests table)
     */
    public function getPendingApprovals(): array
    {
        try {
            if (!Schema::hasTable('dar_requests')) {
                return [];
            }

            $records = DB::table('dar_requests')
                ->where('status_type', '!=', 'completed')
                ->where('status_type', '!=', 'cancelled')
                ->orderBy('id', 'desc')
                ->get();

            return $records->map(fn($r) => (array)$r)->toArray();
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * ดึงประวัติรายการที่อนุมัติแล้วจากฐานข้อมูล MySQL
     */
    public function getApprovedHistory(): array
    {
        try {
            if (!Schema::hasTable('dar_requests')) {
                return [];
            }

            $records = DB::table('dar_requests')
                ->where('status_type', 'completed')
                ->orderBy('id', 'desc')
                ->get();

            return $records->map(fn($r) => (array)$r)->toArray();
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * ดึงประวัติรายการที่ถูกปฏิเสธ/ยกเลิกจากฐานข้อมูล MySQL
     */
    public function getRejectedHistory(): array
    {
        if (!Schema::hasTable('dar_requests')) {
            return [];
        }

        $records = DB::table('dar_requests')
            ->where('status_type', 'cancelled')
            ->orderBy('id', 'desc')
            ->get();

        return $records->map(fn($r) => (array)$r)->toArray();
    }

    /**
     * ดึงประวัติรายการที่ส่งกลับแก้ไขจากฐานข้อมูล MySQL
     */
    public function getReturnedHistory(): array
    {
        if (!Schema::hasTable('dar_requests')) {
            return [];
        }

        $records = DB::table('dar_requests')
            ->where('status_type', 'returned')
            ->orderBy('id', 'desc')
            ->get();

        return $records->map(fn($r) => (array)$r)->toArray();
    }

    /**
     * ค้นหาคำขอตาม ID จากฐานข้อมูล MySQL
     */
    public function findById(int|string $id): ?array
    {
        if (!Schema::hasTable('dar_requests')) {
            return null;
        }

        $record = DB::table('dar_requests')
            ->where('id', $id)
            ->orWhere('dar_no', $id)
            ->first();

        return $record ? (array)$record : null;
    }
}
