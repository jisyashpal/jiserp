@extends('layouts.admin')
@section('title', 'Expense Claims')
@section('page_title', 'My Expense Claims')
@section('content')
    <div class="card stat-card">
        <div class="card-header bg-white d-flex justify-content-between">
            <h5 class="mb-0">Expense History</h5>
            <a href="{{ route('expenses.create') }}" class="btn btn-primary"><i class="bi bi-plus"></i> Submit Claim</a>
        </div>
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Submitted</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($expenses as $expense)
                        <tr>
                            <td>{{ $expense->title }}</td>
                            <td>₹{{ number_format($expense->amount, 2) }}</td>
                            <td>{{ $expense->expense_date->format('d M Y') }}</td>
                            <td><span
                                    class="badge bg-{{ $expense->status == 'paid' ? 'success' : ($expense->status == 'rejected' ? 'danger' : 'warning') }}">{{ ucfirst(str_replace('_', ' ', $expense->status)) }}</span>
                            </td>
                            <td>{{ $expense->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">No expense claims found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $expenses->links() }}
        </div>
    </div>
@endsection
