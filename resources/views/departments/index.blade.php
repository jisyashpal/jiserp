@extends('layouts.admin')
@section('title', 'Departments')
@section('page_title', 'Departments')
@section('content')
    <div class="card stat-card">
        <div class="card-header bg-white d-flex justify-content-between">
            <h5 class="mb-0">All Departments</h5>
            <a href="{{ route('departments.create') }}" class="btn btn-primary"><i class="bi bi-plus"></i> Add</a>
        </div>
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Branch</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($departments as $dept)
                        <tr>
                            <td>{{ $dept->name }}</td>
                            <td>{{ $dept->branch->name ?? 'N/A' }}</td>
                            <td><span class="badge bg-success">Active</span></td>
                            <td>
                                <a href="{{ route('departments.edit', $dept) }}" class="btn btn-sm btn-warning"><i
                                        class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('departments.destroy', $dept) }}" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete?')"><i
                                            class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">No departments found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $departments->links() }}
        </div>
    </div>
@endsection
