@extends('layouts.admin')
@section('title', 'Edit Employee')
@section('page_title', 'Edit Employee')
@section('content')
    <div class="card stat-card">
        <div class="card-body">
            <form method="POST" action="{{ route('employees.update', $employee) }}" enctype="multipart/form-data">
                @csrf @method('PUT')

                <!-- Personal Information -->
                <h5 class="mb-3"><i class="bi bi-person"></i> Personal Information</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label">Full Name*</label>
                        <input type="text" name="name" class="form-control" value="{{ $employee->name }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Employee Code*</label>
                        <input type="text" name="employee_code" class="form-control"
                            value="{{ $employee->employee_code }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Date of Birth</label>
                        <input type="date" name="date_of_birth" class="form-control"
                            value="{{ $employee->date_of_birth?->format('Y-m-d') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Gender*</label>
                        <select name="gender" class="form-select" required>
                            <option value="male" {{ $employee->gender == 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ $employee->gender == 'female' ? 'selected' : '' }}>Female</option>
                            <option value="other" {{ $employee->gender == 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Blood Group</label>
                        <select name="blood_group" class="form-select">
                            <option value="">Select</option>
                            @foreach (['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $bg)
                                <option value="{{ $bg }}" {{ $employee->blood_group == $bg ? 'selected' : '' }}>
                                    {{ $bg }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Marital Status</label>
                        <select name="marital_status" class="form-select">
                            <option value="">Select</option>
                            @foreach (['single', 'married', 'divorced', 'widowed'] as $status)
                                <option value="{{ $status }}"
                                    {{ $employee->marital_status == $status ? 'selected' : '' }}>{{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Profile Photo</label>
                        <input type="file" name="profile_photo" class="form-control" accept="image/*">
                        @if ($employee->profile_photo)
                            <small class="text-muted">Current: <a href="{{ asset('storage/' . $employee->profile_photo) }}"
                                    target="_blank">View</a></small>
                        @endif
                    </div>
                </div>

                <!-- Contact Information -->
                <h5 class="mb-3"><i class="bi bi-telephone"></i> Contact Information</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label">Phone*</label>
                        <input type="text" name="phone" class="form-control" value="{{ $employee->phone }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Email*</label>
                        <input type="email" name="email" class="form-control" value="{{ $employee->email }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">New Password</label>
                        <input type="password" name="password" class="form-control"
                            placeholder="Leave blank to keep current">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Current Address</label>
                        <textarea name="current_address" class="form-control" rows="2">{{ $employee->current_address }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Permanent Address</label>
                        <textarea name="permanent_address" class="form-control" rows="2">{{ $employee->permanent_address }}</textarea>
                    </div>
                </div>

                <!-- Emergency Contact -->
                <h5 class="mb-3"><i class="bi bi-exclamation-triangle"></i> Emergency Contact</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label">Contact Name</label>
                        <input type="text" name="emergency_contact_name" class="form-control"
                            value="{{ $employee->emergency_contact_name }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Contact Number</label>
                        <input type="text" name="emergency_contact" class="form-control"
                            value="{{ $employee->emergency_contact }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Relation</label>
                        <input type="text" name="emergency_contact_relation" class="form-control"
                            value="{{ $employee->emergency_contact_relation }}">
                    </div>
                </div>

                <!-- Professional Information -->
                <h5 class="mb-3"><i class="bi bi-briefcase"></i> Professional Information</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label">Department*</label>
                        <select name="department_id" class="form-select" required>
                            @foreach ($departments as $dept)
                                <option value="{{ $dept->id }}"
                                    {{ $employee->department_id == $dept->id ? 'selected' : '' }}>{{ $dept->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Designation*</label>
                        <select name="designation_id" class="form-select" required>
                            @foreach ($designations as $desig)
                                <option value="{{ $desig->id }}"
                                    {{ $employee->designation_id == $desig->id ? 'selected' : '' }}>{{ $desig->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Shift</label>
                        <select name="shift_id" class="form-select">
                            <option value="">Select Shift</option>
                            @foreach ($shifts as $shift)
                                <option value="{{ $shift->id }}"
                                    {{ $employee->shift_id == $shift->id ? 'selected' : '' }}>{{ $shift->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Joining Date*</label>
                        <input type="date" name="joining_date" class="form-control"
                            value="{{ $employee->joining_date?->format('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Qualification</label>
                        <input type="text" name="qualification" class="form-control"
                            value="{{ $employee->qualification }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Experience (Years)</label>
                        <input type="number" name="experience_years" class="form-control"
                            value="{{ $employee->experience_years }}" min="0">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Previous Company</label>
                        <input type="text" name="previous_company" class="form-control"
                            value="{{ $employee->previous_company }}">
                    </div>
                </div>

                <!-- Financial Information -->
                <h5 class="mb-3"><i class="bi bi-bank"></i> Financial Information</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label">Bank Account Number</label>
                        <input type="text" name="bank_account_no" class="form-control"
                            value="{{ $employee->bank_account_no }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Bank Name</label>
                        <input type="text" name="bank_name" class="form-control" value="{{ $employee->bank_name }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">IFSC Code</label>
                        <input type="text" name="bank_ifsc" class="form-control" value="{{ $employee->bank_ifsc }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">PAN Card</label>
                        <input type="text" name="pan_card" class="form-control" value="{{ $employee->pan_card }}"
                            maxlength="10">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Aadhar Card</label>
                        <input type="text" name="aadhar_card" class="form-control"
                            value="{{ $employee->aadhar_card }}" maxlength="12">
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Update Employee</button>
                    <a href="{{ route('employees.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
