<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApprovalAuthority extends Model
{
    use HasFactory;

    protected $connection = 'mysql';
    protected $table = 'approval_authorities';

    protected $fillable = [
        'emp_id',
        'emp_code',
        'emp_name',
        'position_title',
        'approval_step',
        'step_name',
        'department_scope',
        'document_type_scope',
        'can_approve',
        'can_reject',
        'can_return',
        'status',
        'assigned_by',
        'notes',
    ];

    protected $casts = [
        'department_scope' => 'array',
        'document_type_scope' => 'array',
        'can_approve' => 'boolean',
        'can_reject' => 'boolean',
        'can_return' => 'boolean',
    ];

    /**
     * ความสัมพันธ์: ผู้ใช้งาน / พนักงาน จาก User (appkum_user.employees)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'emp_id', 'id');
    }

    /**
     * นิยามขั้นตอนการอนุมัติของระบบ (ดึงแบบไดนามิกจากตาราง workflow_steps ในฐานข้อมูล)
     */
    public static function getApprovalSteps(): array
    {
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('workflow_steps')) {
                $dbSteps = WorkflowStep::where('status', 'active')
                    ->orderBy('sort_order')
                    ->orderBy('step_no')
                    ->get();

                if ($dbSteps->isNotEmpty()) {
                    $result = [];
                    foreach ($dbSteps as $s) {
                        $result[$s->step_code] = [
                            'code'        => $s->step_code,
                            'step_no'     => (int) $s->step_no,
                            'name'        => $s->name,
                            'name_en'     => $s->name_en ?? $s->name,
                            'color'       => $s->color,
                            'badge_class' => $s->badge_class,
                            'icon'        => $s->icon,
                            'desc'        => $s->description ?? '',
                            'sla_days'    => (int) $s->sla_days,
                            'can_approve' => (bool) $s->can_approve,
                            'can_reject'  => (bool) $s->can_reject,
                            'can_return'  => (bool) $s->can_return,
                            'can_skip'    => (bool) $s->can_skip,
                        ];
                    }
                    return $result;
                }
            }
        } catch (\Throwable $e) {
            // Fallback เมื่อยังไม่พร้อม
        }

        return [
            'step1_di' => [
                'code' => 'step1_di',
                'step_no' => 1,
                'name' => 'Step 1: เจ้าหน้าที่ DI / ผู้ทบทวน',
                'name_en' => 'DI Officer / Reviewer',
                'color' => 'warning',
                'badge_class' => 'bg-label-warning',
                'icon' => 'ti tabler-clipboard-check',
                'desc' => 'ทบทวนความครบถ้วนสมบูรณ์ของคำขอขึ้นทะเบียน แก้ไข หรือยกเลิกเอกสาร'
            ],
            'step2_qmr' => [
                'code' => 'step2_qmr',
                'step_no' => 2,
                'name' => 'Step 2: ผู้จัดการแผนก / QMR',
                'name_en' => 'Dept Head / QMR Approval',
                'color' => 'info',
                'badge_class' => 'bg-label-info',
                'icon' => 'ti tabler-shield-check',
                'desc' => 'ตรวจสอบความถูกต้องทางเทคนิค ข้อกำหนด ISO และรับรองความสอดคล้อง'
            ],
            'step3_ceo' => [
                'code' => 'step3_ceo',
                'step_no' => 3,
                'name' => 'Step 3: ผู้บริหารสูงสุด / CEO',
                'name_en' => 'CEO / Executive Sign-off',
                'color' => 'primary',
                'badge_class' => 'bg-label-primary',
                'icon' => 'ti tabler-award',
                'desc' => 'ลงนามอนุมัติเพื่อประกาศบังคับใช้และแจกจ่ายเอกสารอย่างเป็นทางการ (Distribution)'
            ],
            'dcc' => [
                'code' => 'dcc',
                'step_no' => 4,
                'name' => 'DCC Controller (ผู้ควบคุมระบบเอกสาร)',
                'name_en' => 'DCC / Document Controller',
                'color' => 'success',
                'badge_class' => 'bg-label-success',
                'icon' => 'ti tabler-folders',
                'desc' => 'ตรวจสอบรหัสเอกสาร ลำดับการจัดเก็บ และจัดการแจกจ่ายเอกสาร'
            ],
        ];
    }

    /**
     * ข้อมูล Step ปัจจุบัน
     */
    public function getStepConfigAttribute(): array
    {
        $steps = self::getApprovalSteps();
        return $steps[$this->approval_step] ?? [
            'code' => $this->approval_step,
            'step_no' => 0,
            'name' => $this->step_name ?? $this->approval_step,
            'name_en' => 'Custom Step',
            'color' => 'secondary',
            'badge_class' => 'bg-label-secondary',
            'icon' => 'ti tabler-check',
            'desc' => '-'
        ];
    }

    /**
     * ดึงข้อความสรุปขอบเขตแผนก
     */
    public function getDepartmentScopeDisplayAttribute(): string
    {
        $scope = $this->department_scope;
        if (empty($scope) || in_array('ALL', (array)$scope)) {
            return 'ทุกแผนก (All Departments)';
        }
        return implode(', ', (array)$scope);
    }

    /**
     * ดึงข้อความสรุปประเภทเอกสารที่อนุมัติได้
     */
    public function getDocumentTypeScopeDisplayAttribute(): string
    {
        $scope = $this->document_type_scope;
        if (empty($scope) || in_array('ALL', (array)$scope)) {
            return 'ทุกประเภทเอกสาร (All Types)';
        }
        return implode(', ', (array)$scope);
    }

    /**
     * Scope เฉพาะรายการที่เปิดใช้งาน
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}

