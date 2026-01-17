@extends('layouts.admin')
@section('title', 'Edit Project')
@section('page_title', 'Edit Project')
@section('content')
    <div class="card stat-card">
        <div class="card-body">
            <form method="POST" action="{{ route('projects.update', $project) }}">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Client*</label>
                        <select name="client_id" class="form-select" required>
                            @foreach ($clients as $client)
                                <option value="{{ $client->id }}"
                                    {{ $project->client_id == $client->id ? 'selected' : '' }}>{{ $client->company_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Project Title*</label>
                        <input type="text" name="title" class="form-control" value="{{ $project->title }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Status*</label>
                        <select name="status" class="form-select" required>
                            <option value="planned" {{ $project->status == 'planned' ? 'selected' : '' }}>Planned</option>
                            <option value="in_progress" {{ $project->status == 'in_progress' ? 'selected' : '' }}>In
                                Progress</option>
                            <option value="completed" {{ $project->status == 'completed' ? 'selected' : '' }}>Completed
                            </option>
                            <option value="on_hold" {{ $project->status == 'on_hold' ? 'selected' : '' }}>On Hold</option>
                        </select>
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-warning"><i class="bi bi-save"></i> Update Project</button>
                    <a href="{{ route('projects.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
