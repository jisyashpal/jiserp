<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\{User, Company, Branch, Department, Designation, Shift, LeaveType};
use Illuminate\Support\Facades\Hash;

class DefaultDataSeeder extends Seeder {
    public function run(): void {
        $company = Company::create(['name' => 'JIS Corporation', 'email' => 'info@jis.com', 'phone' => '+91-1234567890', 'address' => 'Corporate Office', 'is_active' => true]);
        $branch = Branch::create(['company_id' => $company->id, 'name' => 'Head Office', 'location' => 'Main Street, City', 'is_active' => true]);
        
        $itDept = Department::create(['branch_id' => $branch->id, 'name' => 'Information Technology', 'is_active' => true]);
        $hrDept = Department::create(['branch_id' => $branch->id, 'name' => 'Human Resources', 'is_active' => true]);
        $financeDept = Department::create(['branch_id' => $branch->id, 'name' => 'Finance & Accounts', 'is_active' => true]);
        
        Designation::create(['department_id' => $itDept->id, 'title' => 'Senior Developer', 'level' => 3, 'min_salary' => 50000, 'max_salary' => 80000]);
        Designation::create(['department_id' => $hrDept->id, 'title' => 'HR Manager', 'level' => 4, 'min_salary' => 60000, 'max_salary' => 90000]);
        Designation::create(['department_id' => $financeDept->id, 'title' => 'Accountant', 'level' => 3, 'min_salary' => 45000, 'max_salary' => 70000]);
        
        Shift::create(['name' => 'General Shift (9-6)', 'start_time' => '09:00:00', 'end_time' => '18:00:00', 'late_mark_after_mins' => 15, 'half_day_after_mins' => 120, 'is_active' => true]);
        Shift::create(['name' => 'Night Shift (10-7)', 'start_time' => '22:00:00', 'end_time' => '07:00:00', 'late_mark_after_mins' => 15, 'half_day_after_mins' => 120, 'is_active' => true]);
        
        LeaveType::create(['name' => 'Casual Leave', 'yearly_quota' => 12, 'carry_forward' => true, 'max_carry_forward' => 5, 'applicable_to' => 'all', 'is_paid' => true, 'is_active' => true]);
        LeaveType::create(['name' => 'Sick Leave', 'yearly_quota' => 10, 'carry_forward' => false, 'applicable_to' => 'all', 'is_paid' => true, 'is_active' => true]);
        LeaveType::create(['name' => 'Maternity Leave', 'yearly_quota' => 180, 'carry_forward' => false, 'applicable_to' => 'female', 'is_paid' => true, 'is_active' => true]);
        
        $admin = User::create(['name' => 'Super Admin', 'email' => 'admin@jis.com', 'password' => Hash::make('password'), 'employee_code' => 'JIS001', 'department_id' => $itDept->id, 'joining_date' => now(), 'is_active' => true]);
        $admin->assignRole('Super Admin');
        
        // Add test employee
        $employee = User::create(['name' => 'John Doe', 'email' => 'employee@jis.com', 'password' => Hash::make('password'), 'employee_code' => 'JIS002', 'department_id' => $itDept->id, 'designation_id' => 1, 'shift_id' => 1, 'joining_date' => now(), 'gender' => 'male', 'phone' => '+91-9876543210', 'is_active' => true]);
        $employee->assignRole('Employee');
    }
}
