<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder {
    public function run(): void {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        
        $permissions = ['view_users', 'create_users', 'edit_users', 'delete_users', 'manage_companies', 'manage_branches',
            'manage_departments', 'view_clients', 'manage_clients', 'view_projects', 'manage_projects', 'assign_projects',
            'view_attendance', 'manage_own_attendance', 'manage_all_attendance', 'lock_attendance', 'apply_leave', 'approve_leaves',
            'view_all_leaves', 'view_own_salary', 'view_all_salaries', 'manage_payroll', 'process_payroll', 'view_ledgers',
            'manage_ledgers', 'submit_expense', 'approve_expense_manager', 'approve_expense_accountant', 'pay_expense',
            'view_reports', 'view_financial_reports'];
        
        foreach ($permissions as $permission) { Permission::create(['name' => $permission]); }
        
        $superAdmin = Role::create(['name' => 'Super Admin']);
        $superAdmin->givePermissionTo(Permission::all());
        
        $hrManager = Role::create(['name' => 'HR Manager']);
        $hrManager->givePermissionTo(['view_users', 'create_users', 'edit_users', 'manage_companies', 'manage_branches',
            'manage_departments', 'view_clients', 'manage_clients', 'view_projects', 'manage_projects', 'assign_projects',
            'view_attendance', 'manage_all_attendance', 'lock_attendance', 'approve_leaves', 'view_all_leaves',
            'view_all_salaries', 'view_reports']);
        
        $accountant = Role::create(['name' => 'Accountant']);
        $accountant->givePermissionTo(['view_users', 'view_attendance', 'view_all_salaries', 'manage_payroll', 'process_payroll',
            'view_ledgers', 'manage_ledgers', 'approve_expense_accountant', 'pay_expense', 'view_financial_reports']);
        
        $manager = Role::create(['name' => 'Department Manager']);
        $manager->givePermissionTo(['view_users', 'view_projects', 'assign_projects', 'view_attendance', 'approve_leaves', 'approve_expense_manager']);
        
        $employee = Role::create(['name' => 'Employee']);
        $employee->givePermissionTo(['manage_own_attendance', 'apply_leave', 'view_own_salary', 'submit_expense', 'view_projects']);
    }
}
