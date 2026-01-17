@extends('layouts.admin')
@section('title', 'Leave Requests')
@section('page_title', 'My Leave Requests')
@section('content')
    <div class="card stat-card">
        <div class="card-header bg-white d-flex justify-content-between">
            <h5 class="mb-0">Leave History</h5>
            <a href="{{ route('leaves.create') }}" class="btn btn-primary"><i class="bi bi-plus"></i> Apply Leave</a>
        </div>
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Leave Type</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Days</th>
                        <th>Status</th>
                        <th>Approved By</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leaves as $leave)
                        <tr>
                            <td>{{ $leave->leaveType->name }}</td>
                            <td>{{ $leave->start_date->format('d M Y') }}</td>
                            <td>{{ $leave->end_date->format('d M Y') }}</td>
                            <td>{{ $leave->total_days }}</td>
                            <td><span
                                    class="badge bg-{{ $leave->status == 'approved' ? 'success' : ($leave->status == 'rejected' ? 'danger' : 'warning') }}">{{ ucfirst($leave->status) }}</span>
                            </td>
                            <td>{{ $leave->approver->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No leave requests found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $leaves->links() }}
        </div>
    </div>
@endsection
