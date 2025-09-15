<?php

namespace App\Livewire\Users;

use App\Models\Employee;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class Profile extends Component
{

    public $name;
    public $email;
    public $staff_code;
    public $password;
    public $role_id;

    public $roles;  // برای select option
    public $employees; // برای نمایش لیست


    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:mysql_hos1.employees,email',
        'staff_code' => 'required|string|unique:mysql_hos1.employees,staff_code',
        'password' => 'required|string|min:6',
        'role_id' => 'required|exists:mysql_hos1.roles,id',
    ];

    public function mount()
    {
        // دریافت رول‌ها از جدول roles
        $this->roles = Role::all();

        // دریافت کاربران موجود
        $this->employees = Employee::with('role')->get();
    }

    public function save()
    {
        $this->validate();

        $employee = Employee::create([
            'name' => $this->name,
            'email' => $this->email,
            'staff_code' => $this->staff_code,
            'password' => Hash::make($this->password),
            'role_id' => $this->role_id,
        ]);

        // ریفرش لیست کاربران
        $this->employees = Employee::with('role')->get();

        // ریست کردن فرم
        $this->reset(['name','email','staff_code','password','role_id']);
    }




    public function render()
    {
        return view('livewire.users.profile');
    }
}
