<?php

namespace App\Modules\Distribution\Models;

use Illuminate\Database\Eloquent\Model;

class DistributionItem extends Model
{
    protected $table = 'distribution_items';

    protected $fillable = [
        'document_id',
        'document_code',
        'document_title',
        'version',
        'department',
        'recipient_user_id',
        'recipient_name',
        'is_acknowledged',
        'acknowledged_at',
        'distributed_at',
    ];

    /**
     * Get mock distribution items
     */
    public static function getMockItems(): array
    {
        return [
            [
                'id' => 1,
                'document_code' => 'WI-QA-001',
                'title' => 'ขั้นตอนการตรวจสอบคุณภาพชิ้นงานฉีดพลาสติกขั้นต้น',
                'version' => '3.0',
                'target_dept' => 'QA, Production, Warehouse',
                'distributed_date' => '2026-03-25',
                'due_date' => '2026-04-01',
                'total_recipients' => 45,
                'acknowledged_count' => 38,
                'ack_rate' => 84,
                'status' => 'In Progress',
            ],
            [
                'id' => 2,
                'document_code' => 'QM-ALL-001',
                'title' => 'คู่มือระบบบริหารคุณภาพองค์กร ISO 9001:2026 / IATF 16949',
                'version' => '5.0',
                'target_dept' => 'All Departments',
                'distributed_date' => '2026-02-05',
                'due_date' => '2026-02-19',
                'total_recipients' => 120,
                'acknowledged_count' => 120,
                'ack_rate' => 100,
                'status' => 'Completed',
            ],
            [
                'id' => 3,
                'document_code' => 'SOP-PROD-004',
                'title' => 'ระเบียบปฏิบัติการตั้งค่าแม่พิมพ์และความปลอดภัยของเครื่องฉีด',
                'version' => '2.1',
                'target_dept' => 'Production, Maintenance',
                'distributed_date' => '2026-03-20',
                'due_date' => '2026-03-27',
                'total_recipients' => 32,
                'acknowledged_count' => 29,
                'ack_rate' => 91,
                'status' => 'In Progress',
            ],
        ];
    }
}
