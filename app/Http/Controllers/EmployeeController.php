<?php

namespace App\Http\Controllers;

use App\Models\{User, Department, Designation, Shift};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Hash, Storage};

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = User::with(['department', 'designation'])->where('is_active', true)->paginate(15);
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        $departments = Department::where('is_active', true)->get();
        $designations = Designation::all();
        $shifts = Shift::where('is_active', true)->get();
        return view('employees.create', compact('departments', 'designations', 'shifts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'employee_code' => 'required|unique:users',
            'department_id' => 'required|exists:departments,id',
            'designation_id' => 'required|exists:designations,id',
            'shift_id' => 'nullable|exists:shifts,id',
            'joining_date' => 'required|date',
            'date_of_birth' => 'nullable|date',
            'gender' => 'required|in:male,female,other',
            'blood_group' => 'nullable|in:A+,A-,B+,B-,O+,O-,AB+,AB-',
            'marital_status' => 'nullable|in:single,married,divorced,widowed',
            'phone' => 'required|string',
            'emergency_contact' => 'nullable|string',
            'emergency_contact_name' => 'nullable|string',
            'emergency_contact_relation' => 'nullable|string',
            'current_address' => 'nullable|string',
            'permanent_address' => 'nullable|string',
            'qualification' => 'nullable|string',
            'experience_years' => 'nullable|integer',
            'previous_company' => 'nullable|string',
            'bank_account_no' => 'nullable|string',
            'bank_name' => 'nullable|string',
            'bank_ifsc' => 'nullable|string',
            'pan_card' => 'nullable|string|max:10',
            'aadhar_card' => 'nullable|string|max:12',
            'profile_photo' => 'nullable|image|max:2048',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['is_active'] = true;

        // Handle profile photo upload
        if ($request->hasFile('profile_photo')) {
            $validated['profile_photo'] = $request->file('profile_photo')->store('profiles', 'public');
        }

        $user = User::create($validated);
        $user->assignRole('Employee');

        return redirect()->route('employees.index')->with('success', 'Employee created successfully!');
    }

    public function edit(User $employee)
    {
        $departments = Department::where('is_active', true)->get();
        $designations = Designation::all();
        $shifts = Shift::where('is_active', true)->get();
        return view('employees.edit', compact('employee', 'departments', 'designations', 'shifts'));
    }

    public function update(Request $request, User $employee)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $employee->id,
            'password' => 'nullable|min:6',
            'employee_code' => 'required|unique:users,employee_code,' . $employee->id,
            'department_id' => 'required|exists:departments,id',
            'designation_id' => 'required|exists:designations,id',
            'shift_id' => 'nullable|exists:shifts,id',
            'joining_date' => 'required|date',
            'date_of_birth' => 'nullable|date',
            'gender' => 'required|in:male,female,other',
            'blood_group' => 'nullable|in:A+,A-,B+,B-,O+,O-,AB+,AB-',
            'marital_status' => 'nullable|in:single,married,divorced,widowed',
            'phone' => 'required|string',
            'emergency_contact' => 'nullable|string',
            'emergency_contact_name' => 'nullable|string',
            'emergency_contact_relation' => 'nullable|string',
            'current_address' => 'nullable|string',
            'permanent_address' => 'nullable|string',
            'qualification' => 'nullable|string',
            'experience_years' => 'nullable|integer',
            'previous_company' => 'nullable|string',
            'bank_account_no' => 'nullable|string',
            'bank_name' => 'nullable|string',
            'bank_ifsc' => 'nullable|string',
            'pan_card' => 'nullable|string|max:10',
            'aadhar_card' => 'nullable|string|max:12',
            'profile_photo' => 'nullable|image|max:2048',
        ]);

        // Only update password if provided
        if ($request->filled('password')) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        // Handle profile photo upload
        if ($request->hasFile('profile_photo')) {
            // Delete old photo if exists
            if ($employee->profile_photo) {
                Storage::disk('public')->delete($employee->profile_photo);
            }
            $validated['profile_photo'] = $request->file('profile_photo')->store('profiles', 'public');
        }

        $employee->update($validated);
        return redirect()->route('employees.index')->with('success', 'Employee updated successfully!');
    }

    public function destroy(User $employee)
    {
        $employee->delete();
        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully!');
    }
}
