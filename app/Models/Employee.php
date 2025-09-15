<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Employee extends Model
{
    use HasFactory, Notifiable;

    protected $connection = 'mysql_hos1';
    protected $table = 'employees';

    protected $fillable = [
        'name',
        'email',
        'staff_code',
        'password',
        'role_id',
    ];

    protected $hidden = [
        'password',
    ];

    // رابطه با نقش
    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id', 'id');
    }

    // رابطه با لاگ‌ها
    public function logs()
    {
        return $this->hasMany(EmployeeLog::class, 'employee_id', 'id');
    }
}
