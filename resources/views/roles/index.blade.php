@extends('layouts.admin')
@section('title', 'Roles & Permissions')
@section('page_title', 'Role Management')
@section('content')
    <div class="card stat-card">
        <div class="card-header bg-white d-flex justify-content-between">
            <h5 class="mb-0">All Roles</h5>
            <a href="{{ route('roles.create') }}" class="btn btn-primary"><i class="bi bi-plus"></i> Add Role</a>
        </div>
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Role Name</th>
                        <th>Permissions</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($roles as $role)
                        <tr>
                            <td><strong>{{ $role->name }}</strong></td>
                            <td><span class="badge bg-info">{{ $role->permissions->count() }} permissions</span></td>
                            <td>
                                <a href="{{ route('roles.edit', $role) }}" class="btn btn-sm btn-warning"><i
                                        class="bi bi-pencil"></i></a>
                                @if ($role->name != 'Super Admin')
                                    <form method="POST" action="{{ route('roles.destroy', $role) }}" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-danger" onclick="return confirm('Delete?')"><i
                                                class="bi bi-trash"></i></button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center">No roles found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $roles->links() }}
        </div>
    </div>
@endsection
