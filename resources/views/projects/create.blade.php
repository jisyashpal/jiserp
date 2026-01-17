@extends('layouts.admin')
@section('title', 'Create Project')
@section('page_title', 'Create New Project')
@section('content')
    <div class="card stat-card">
        <div class="card-body">
            <form method="POST" action="{{ route('projects.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Client*</label>
                        <select name="client_id" class="form-select @error('client_id') is-invalid @enderror" required>
                            <option value="">Select Client</option>
                            @foreach ($clients as $client)
                                <option value="{{ $client->id }}">{{ $client->company_name }}</option>
                            @endforeach
                        </select>
                        @error('client_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Project Title*</label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                            value="{{ old('title') }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Start Date</label>
                        <input type="date" name="start_date" class="form-control" value="{{ old('start_date') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Deadline</label>
                        <input type="date" name="deadline" class="form-control" value="{{ old('deadline') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Budget (₹)</label>
                        <input type="number" name="budget" class="form-control" value="{{ old('budget') }}"
                            step="0.01">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Status*</label>
                        <select name="status" class="form-select" required>
                            <option value="planned">Planned</option>
                            <option value="in_progress">In Progress</option>
                            <option value="completed">Completed</option>
                            <option value="on_hold">On Hold</option>
                        </select>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Assign Team Members</label>
                        <select name="team_members[]" class="form-select" multiple size="5">
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->employee_code }})
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Hold Ctrl to select multiple</small>
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-warning"><i class="bi bi-save"></i> Create Project</button>
                    <a href="{{ route('projects.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
