<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    /**
     * ใช้ฐานข้อมูลหลัก appkml_qms (connection: mysql)
     */
    protected $connection = 'mysql';
    protected $table = 'roles';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'color',
        'icon',
        'permissions',
        'status',
    ];

    protected $casts = [
        'permissions' => 'array',
    ];

    /**
     * ความสัมพันธ์: ผู้ใช้งานที่ได้รับสิทธิ์นี้
     */
    public function userRoles()
    {
        return $this->hasMany(UserRole::class, 'role_id');
    }

    /**
     * Scope เฉพาะ Role ที่เปิดใช้งาน
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
