<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $connection = 'mysql';
    protected $table = 'departments';

    protected $fillable = [
        'seq',
        'name',
        'name_th',
        'code',
        'parent_id',
        'parent_code',
        'is_main',
        'status',
        'description',
    ];

    protected $casts = [
        'seq' => 'integer',
        'is_main' => 'boolean',
    ];

    /**
     * ความสัมพันธ์: แผนกหลัก (Parent Department)
     */
    public function parent()
    {
        return $this->belongsTo(Department::class, 'parent_id');
    }

    /**
     * ความสัมพันธ์: แผนกย่อย/ส่วนงานย่อย (Sub Departments / Sections)
     */
    public function children()
    {
        return $this->hasMany(Department::class, 'parent_id')->orderBy('seq')->orderBy('code');
    }

    /**
     * Scope เฉพาะแผนกที่เปิดใช้งาน
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope เฉพาะแผนกหลัก
     */
    public function scopeMain($query)
    {
        return $query->where('is_main', true);
    }
}
