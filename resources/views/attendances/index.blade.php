@extends('layouts.admin')
@section('title', 'Attendance')
@section('page_title', 'Attendance Management')
@section('content')
    <div class="card stat-card">
        <div class="card-header bg-white d-flex justify-content-between">
            <h5 class="mb-0">Today's Attendance</h5>
            <a href="{{ route('attendances.create') }}" class="btn btn-info"><i class="bi bi-clock"></i> Mark Attendance</a>
        </div>
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Date</th>
                        <th>Clock In</th>
                        <th>Clock Out</th>
                        <th>Status</th>
                        <th>Late</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendances as $att)
                        <tr>
                            <td>{{ $att->user->name }}</td>
                            <td>{{ $att->date->format('d M Y') }}</td>
                            <td>{{ $att->clock_in ?? '-' }}</td>
                            <td>{{ $att->clock_out ?? '-' }}</td>
                            <td><span
                                    class="badge bg-{{ $att->status == 'present' ? 'success' : 'danger' }}">{{ ucfirst($att->status) }}</span>
                            </td>
                            <td>{{ $att->is_late ? '✓' : '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No attendance records found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $attendances->links() }}
        </div>
    </div>
@endsection
