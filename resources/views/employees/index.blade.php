@extends('layouts.admin')
@section('title', 'Employees')
@section('page_title', 'Employee Management')
@section('content')
    <div class="card stat-card">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">All Employees</h5>
            <a href="{{ route('employees.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Add
                Employee</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Photo</th>
                            <th>Code</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Department</th>
                            <th>Designation</th>
                            <th>Joining Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($employees as $emp)
                            <tr>
                                <td>
                                    @if ($emp->profile_photo)
                                        <img src="{{ asset('storage/' . $emp->profile_photo) }}" alt="{{ $emp->name }}"
                                            class="rounded-circle" width="40" height="40">
                                    @else
                                        <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center"
                                            style="width:40px;height:40px;">
                                            {{ strtoupper(substr($emp->name, 0, 1)) }}
                                        </div>
                                    @endif
                                </td>
                                <td><strong>{{ $emp->employee_code }}</strong></td>
                                <td>{{ $emp->name }}</td>
                                <td>{{ $emp->email }}</td>
                                <td>{{ $emp->phone ?? '-' }}</td>
                                <td>{{ $emp->department->name ?? 'N/A' }}</td>
                                <td>{{ $emp->designation->title ?? 'N/A' }}</td>
                                <td>{{ $emp->joining_date?->format('d M Y') ?? '-' }}</td>
                                <td><span
                                        class="badge bg-{{ $emp->is_active ? 'success' : 'danger' }}">{{ $emp->is_active ? 'Active' : 'Inactive' }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('employees.edit', $emp) }}" class="btn btn-sm btn-warning"
                                        title="Edit"><i class="bi bi-pencil"></i></a>
                                    <form method="POST" action="{{ route('employees.destroy', $emp) }}" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-danger"
                                            onclick="return confirm('Delete this employee?')" title="Delete"><i
                                                class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center">No employees found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $employees->links() }}
        </div>
    </div>
@endsection
