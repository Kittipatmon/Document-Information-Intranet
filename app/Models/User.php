<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Database connection to appkum_user
     */
    protected $connection = 'userkmlnew';

    /**
     * Table name in appkum_user
     */
    protected $table = 'employees';

    /**
     * Timestamp handling (table has created_at but no updated_at)
     */
    public $timestamps = false;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'emp_code',
        'firstname',
        'lastname',
        'email',
        'username',
        'password',
        'dept_id',
        'status',
        'role',
        'profile_pic',
        'signature',
        'resign_date',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
    ];

    /**
     * Legacy employees table does not have remember_token column
     */
    public function getRememberTokenName(): string
    {
        return '';
    }

    /**
     * Full Name Accessor (firstname + lastname)
     */
    public function getNameAttribute(): string
    {
        $name = trim(($this->firstname ?? '') . ' ' . ($this->lastname ?? ''));
        return $name !== '' ? $name : ($this->username ?? $this->emp_code ?? 'User');
    }

    /**
     * สิทธิ์การใช้งาน QMS จากฐานข้อมูล appkml_qms.user_roles (System Role: Admin / Editor / Viewer)
     */
    public function qmsUserRole()
    {
        return $this->hasOne(UserRole::class, 'emp_id', 'id')->with('role');
    }

    /**
     * สิทธิ์การอนุมัติเอกสารและขั้นตอนสายการอนุมัติ (Approval Authorities)
     */
    public function approvalAuthorities()
    {
        return $this->hasMany(ApprovalAuthority::class, 'emp_id', 'id');
    }

    /**
     * ตรวจสอบว่าพนักงานคนนี้เป็นผู้อนุมัติหรือไม่
     */
    public function isApprover(): bool
    {
        return $this->approvalAuthorities()->where('status', 'active')->exists();
    }

    /**
     * ดึงชื่อ Role ใน QMS (ถ้าไม่มี ให้ใช้ default role)
     */
    public function getQmsRoleNameAttribute(): string
    {
        if ($this->qmsUserRole && $this->qmsUserRole->role) {
            return $this->qmsUserRole->role->name;
        }
        return ($this->role === 'admin') ? 'Admin (ผู้ดูแลระบบ)' : 'Viewer (ผู้เข้าชม/อ่าน)';
    }

    /**
     * ดึงรหัส Role Slug ใน QMS
     */
    public function getQmsRoleSlugAttribute(): string
    {
        if ($this->qmsUserRole && $this->qmsUserRole->role) {
            return $this->qmsUserRole->role->slug;
        }
        return ($this->role === 'admin') ? 'admin' : 'viewer';
    }

    /**
     * สี Badge ของ Role
     */
    public function getQmsRoleColorAttribute(): string
    {
        if ($this->qmsUserRole && $this->qmsUserRole->role) {
            return $this->qmsUserRole->role->color;
        }
        return ($this->role === 'admin') ? 'danger' : 'success';
    }

    /**
     * รูปโปรไฟล์ผู้ใช้งาน (Profile Photo URL) พร้อม fallback ไปยัง Default Avatar
     */
    public function getProfilePhotoUrlAttribute(): string
    {
        if (!empty($this->profile_pic)) {
            $path = ltrim($this->profile_pic, '/');
            if (file_exists(public_path($path))) {
                return asset($path);
            }
            if (file_exists(public_path('uploads/' . $path))) {
                return asset('uploads/' . $path);
            }
            if (file_exists(public_path('storage/' . $path))) {
                return asset('storage/' . $path);
            }
        }

        return asset('assets/img/avatars/1.png');
    }
}
