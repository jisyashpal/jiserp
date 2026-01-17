@extends('layouts.admin')
@section('title', 'Projects')
@section('page_title', 'Project Management')
@section('content')
    <div class="card stat-card">
        <div class="card-header bg-white d-flex justify-content-between">
            <h5 class="mb-0">All Projects</h5>
            <a href="{{ route('projects.create') }}" class="btn btn-warning"><i class="bi bi-plus"></i> New Project</a>
        </div>
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Client</th>
                        <th>Deadline</th>
                        <th>Budget</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($projects as $project)
                        <tr>
                            <td>{{ $project->title }}</td>
                            <td>{{ $project->client->company_name ?? 'N/A' }}</td>
                            <td>{{ $project->deadline ? $project->deadline->format('d M Y') : '-' }}</td>
                            <td>₹{{ number_format($project->budget ?? 0, 2) }}</td>
                            <td><span
                                    class="badge bg-{{ $project->status == 'completed' ? 'success' : 'warning' }}">{{ ucfirst($project->status) }}</span>
                            </td>
                            <td>
                                <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-warning"><i
                                        class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('projects.destroy', $project) }}" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete?')"><i
                                            class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No projects found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $projects->links() }}
        </div>
    </div>
@endsection
