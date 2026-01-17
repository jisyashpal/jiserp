@extends('layouts.admin')
@section('title', 'Payroll')
@section('page_title', 'Payroll Management')
@section('content')
    <div class="card stat-card">
        <div class="card-header bg-white">
            <h5 class="mb-0">Payroll Records</h5>
        </div>
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Month/Year</th>
                        <th>Present Days</th>
                        <th>Gross</th>
                        <th>Deductions</th>
                        <th>Net Salary</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payrolls as $payroll)
                        <tr>
                            <td>{{ $payroll->user->name }}</td>
                            <td>{{ $payroll->month }}/{{ $payroll->year }}</td>
                            <td>{{ $payroll->present_days }}/{{ $payroll->working_days }}</td>
                            <td>₹{{ number_format($payroll->gross_salary, 2) }}</td>
                            <td>₹{{ number_format($payroll->total_deductions, 2) }}</td>
                            <td>₹{{ number_format($payroll->net_salary, 2) }}</td>
                            <td><span
                                    class="badge bg-{{ $payroll->status == 'paid' ? 'success' : 'warning' }}">{{ ucfirst($payroll->status) }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No payroll records found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $payrolls->links() }}
        </div>
    </div>
@endsection
