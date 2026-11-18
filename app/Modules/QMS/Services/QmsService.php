<?php

namespace App\Modules\QMS\Services;

use App\Modules\QMS\Models\QmsStandard;

class QmsService
{
    /**
     * Get all active QMS standards
     */
    public function getStandards(): array
    {
        return QmsStandard::getMockStandards();
    }

    /**
     * Get compliance overview
     */
    public function getComplianceSummary(): array
    {
        return [
            'total_standards'    => 4,
            'total_mapped_docs'  => 499,
            'average_compliance' => 98.1,
            'upcoming_audits'    => [
                [
                    'standard' => 'IATF 16949:2016',
                    'audit_type' => 'Surveillance Audit (TUV Rheinland)',
                    'audit_date' => '2026-05-18',
                    'days_remaining' => 43,
                ],
                [
                    'standard' => 'ISO 9001:2026',
                    'audit_type' => 'Internal Audit Q2',
                    'audit_date' => '2026-04-20',
                    'days_remaining' => 15,
                ],
            ],
        ];
    }
}
