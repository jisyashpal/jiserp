@extends('layouts.admin')
@section('title', 'Edit Role')
@section('page_title', 'Edit Role')
@section('content')
    <div class="card stat-card">
        <div class="card-body">
            <form method="POST" action="{{ route('roles.update', $role) }}">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Role Name*</label>
                    <input type="text" name="name" class="form-control" value="{{ $role->name }}" required
                        {{ $role->name == 'Super Admin' ? 'readonly' : '' }}>
                </div>
                <div class="mb-3">
                    <label class="form-label">Assign Permissions</label>
                    <div class="border p-3 rounded" style="max-height: 400px; overflow-y: auto;">
                        <div class="row">
                            @foreach ($permissions as $permission)
                                <div class="col-md-4">
                                    <div class="form-check">
                                        <input type="checkbox" name="permissions[]" value="{{ $permission->name }}"
                                            class="form-check-input" id="perm{{ $permission->id }}"
                                            {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}>
                                        <label class="form-check-label"
                                            for="perm{{ $permission->id }}">{{ $permission->name }}</label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Update Role</button>
                    <a href="{{ route('roles.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
