<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkflowStep extends Model
{
    use HasFactory;

    protected $connection = 'mysql';
    protected $table = 'workflow_steps';

    protected $fillable = [
        'workflow_code',
        'step_code',
        'step_no',
        'name',
        'name_en',
        'role_slug',
        'required_role',
        'sla_days',
        'can_approve',
        'can_reject',
        'can_return',
        'can_skip',
        'color',
        'icon',
        'description',
        'status',
        'sort_order',
    ];

    protected $casts = [
        'step_no'     => 'integer',
        'sla_days'    => 'integer',
        'can_approve' => 'boolean',
        'can_reject'  => 'boolean',
        'can_return'  => 'boolean',
        'can_skip'    => 'boolean',
        'sort_order'  => 'integer',
    ];

    /**
     * ความสัมพันธ์: ผู้อนุมัติที่ได้รับมอบหมายในขั้นตอนนี้ (ApprovalAuthority)
     */
    public function authorities()
    {
        return $this->hasMany(ApprovalAuthority::class, 'approval_step', 'step_code');
    }

    /**
     * เฉพาะผู้อนุมัติที่มีสถานะ active
     */
    public function activeAuthorities()
    {
        return $this->authorities()->where('status', 'active');
    }

    /**
     * ดึงขั้นตอนการอนุมัติทั้งหมดที่เปิดใช้งาน เรียงตาม sort_order
     */
    public static function getActiveSteps(string $workflowCode = 'dar_workflow')
    {
        return self::where('status', 'active')
            ->where('workflow_code', $workflowCode)
            ->orderBy('sort_order')
            ->orderBy('step_no')
            ->get();
    }

    /**
     * คลาส Badge สี
     */
    public function getBadgeClassAttribute(): string
    {
        return match ($this->color) {
            'warning'   => 'bg-label-warning',
            'info'      => 'bg-label-info',
            'primary'   => 'bg-label-primary',
            'success'   => 'bg-label-success',
            'danger'    => 'bg-label-danger',
            'secondary' => 'bg-label-secondary',
            default     => 'bg-label-primary',
        };
    }

    /**
     * คลาสสีพื้นหลัง
     */
    public function getBgColorClassAttribute(): string
    {
        return match ($this->color) {
            'warning'   => 'bg-warning',
            'info'      => 'bg-info',
            'primary'   => 'bg-primary',
            'success'   => 'bg-success',
            'danger'    => 'bg-danger',
            'secondary' => 'bg-secondary',
            default     => 'bg-primary',
        };
    }
}
