<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class CalibrationCertificate extends Model
{
    use HasFactory;

    /**
     * Explicitly use mysql connection (appkml_qms).
     */
    protected $connection = 'mysql';

    /**
     * The table associated with the model.
     */
    protected $table = 'calibration_certificates';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'equipment_id',
        'equipment_name',
        'department',
        'serial_number',
        'certificate_no',
        'calibration_date',
        'due_date',
        'certificate_file',
        'status',
        'recorded_by',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'calibration_date' => 'date',
        'due_date' => 'date',
    ];

    /**
     * Get computed badge HTML for status.
     */
    public function getStatusBadgeAttribute(): string
    {
        // Check if date has passed or near due
        $now = Carbon::now();
        $due = $this->due_date ? Carbon::parse($this->due_date) : null;

        if ($this->status === 'repair') {
            return '<span class="badge bg-label-warning px-2.5 py-1.5 fs-tiny fw-semibold"><i class="ti tabler-tool me-1"></i>ส่งซ่อม</span>';
        }

        if ($due) {
            if ($due->isPast()) {
                return '<span class="badge bg-label-danger px-2.5 py-1.5 fs-tiny fw-semibold"><i class="ti tabler-alert-triangle me-1"></i>เกินกำหนด</span>';
            }
            $daysLeft = (int) $now->diffInDays($due, false);
            if ($daysLeft >= 0 && $daysLeft <= 30) {
                return '<span class="badge bg-label-warning text-warning px-2.5 py-1.5 fs-tiny fw-semibold"><i class="ti tabler-clock me-1"></i>ใกล้ครบกำหนด</span>';
            }
        }

        if ($this->status === 'due_soon') {
            return '<span class="badge bg-label-warning text-warning px-2.5 py-1.5 fs-tiny fw-semibold"><i class="ti tabler-clock me-1"></i>ใกล้ครบกำหนด</span>';
        }

        return '<span class="badge bg-label-success px-2.5 py-1.5 fs-tiny fw-semibold"><i class="ti tabler-circle-check me-1"></i>ปกติ</span>';
    }

    /**
     * Get status label text.
     */
    public function getStatusLabelAttribute(): string
    {
        switch ($this->status) {
            case 'repair':
                return 'ส่งซ่อม';
            case 'due_soon':
                return 'ใกล้ครบกำหนด';
            case 'overdue':
                return 'เกินกำหนด';
            default:
                return 'ปกติ';
        }
    }
}
