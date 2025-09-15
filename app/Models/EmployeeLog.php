<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeLog extends Model
{
    use HasFactory;

    protected $connection = 'mysql_hos1';
    protected $table = 'employee_logs';

    protected $fillable = [
        'employee_id',
        'action',
        'target_table',
        'target_id',
        'ip_address',
        'device_info',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }
}
