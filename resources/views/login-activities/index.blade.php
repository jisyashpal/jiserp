@extends('layouts.admin')
@section('title', 'Login Activity')
@section('page_title', 'Login Activity Log')
@section('content')
    <div class="card stat-card">
        <div class="card-header bg-white">
            <h5 class="mb-0"><i class="bi bi-clock-history"></i> Recent Login Activities</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>IP Address</th>
                            <th>Browser</th>
                            <th>Login Time</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($activities as $activity)
                            <tr>
                                <td><strong>{{ $activity->user->name }}</strong></td>
                                <td>{{ $activity->user->email }}</td>
                                <td><span
                                        class="badge bg-primary">{{ $activity->user->roles->first()->name ?? 'N/A' }}</span>
                                </td>
                                <td><code>{{ $activity->ip_address }}</code></td>
                                <td><small>{{ \Illuminate\Support\Str::limit($activity->user_agent, 50) }}</small></td>
                                <td>{{ $activity->login_at->format('d M Y, h:i A') }}</td>
                                <td><span
                                        class="badge bg-{{ $activity->status == 'success' ? 'success' : 'danger' }}">{{ ucfirst($activity->status) }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">No login activities found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $activities->links() }}
        </div>
    </div>
@endsection
