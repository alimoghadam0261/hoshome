<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;
    // کانکشن دیتابیس
    protected $connection = 'mysql_hos1';

    // جدول مرتبط
    protected $table = 'roles';

    // ستون‌های قابل پر کردن (Mass Assignment)
    protected $fillable = [
        'name',
        'description',
    ];

    // رابطه با کارمندان
    public function employees()
    {
        return $this->hasMany(Employee::class, 'role_id', 'id');
    }
}
