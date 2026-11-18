<?php

namespace App\Modules\Distribution\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DistributionRecipient extends Model
{
    protected $table = 'distribution_recipients';

    protected $fillable = [
        'distribution_id',
        'recipient_uid',
        'emp_code',
        'name',
        'position',
        'department',
        'email',
        'is_acknowledged',
        'acknowledged_at',
        'acknowledgment_note',
        'ip_address',
        'last_reminder_at',
        'reminder_count',
    ];

    protected $casts = [
        'is_acknowledged' => 'boolean',
        'reminder_count' => 'integer',
    ];

    /**
     * ความสัมพันธ์กับการแจกจ่ายหลัก
     */
    public function distribution(): BelongsTo
    {
        return $this->belongsTo(DocumentDistribution::class, 'distribution_id');
    }
}

