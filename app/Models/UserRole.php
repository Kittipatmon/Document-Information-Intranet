<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserRole extends Model
{
    use HasFactory;

    /**
     * ใช้ฐานข้อมูลหลัก appkml_qms (connection: mysql)
     */
    protected $connection = 'mysql';
    protected $table = 'user_roles';

    protected $fillable = [
        'emp_id',
        'emp_code',
        'role_id',
        'role_code',
        'assigned_by',
        'notes',
    ];

    /**
     * ความสัมพันธ์: Role ใน appkml_qms
     */
    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    /**
     * ความสัมพันธ์: พนักงาน / ผู้ใช้ จาก appkum_user.employees
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'emp_id', 'id');
    }
}
