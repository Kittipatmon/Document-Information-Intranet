<?php

namespace App\Modules\QMS\Models;

use Illuminate\Database\Eloquent\Model;

class QmsStandard extends Model
{
    protected $table = 'qms_standards';

    protected $fillable = [
        'standard_code', // ISO 9001:2026, IATF 16949:2016, ISO 14001:2015
        'name',
        'description',
        'is_active',
    ];

    /**
     * Get mock QMS standards matrix
     */
    public static function getMockStandards(): array
    {
        return [
            [
                'id' => 1,
                'code' => 'ISO 9001:2026',
                'name' => 'ระบบบริหารงานคุณภาพ (Quality Management System)',
                'clauses_count' => 10,
                'mapped_documents_count' => 148,
                'compliance_rate' => 98.5,
                'status' => 'Certified',
            ],
            [
                'id' => 2,
                'code' => 'IATF 16949:2016',
                'name' => 'มาตรฐานการจัดการคุณภาพยานยนต์ (Automotive QMS)',
                'clauses_count' => 10,
                'mapped_documents_count' => 212,
                'compliance_rate' => 96.2,
                'status' => 'Certified',
            ],
            [
                'id' => 3,
                'code' => 'ISO 14001:2015',
                'name' => 'ระบบการจัดการสิ่งแวดล้อม (Environmental Management System)',
                'clauses_count' => 10,
                'mapped_documents_count' => 74,
                'compliance_rate' => 100.0,
                'status' => 'Certified',
            ],
            [
                'id' => 4,
                'code' => 'ISO 45001:2018',
                'name' => 'ระบบการจัดการอาชีวอนามัยและความปลอดภัย (OH&S)',
                'clauses_count' => 10,
                'mapped_documents_count' => 65,
                'compliance_rate' => 97.8,
                'status' => 'Certified',
            ],
        ];
    }
}
