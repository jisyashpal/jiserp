@extends('layouts.admin')
@section('title', 'Dashboard - JIS HRMS')
@section('page_title', 'Dashboard')
@section('content')
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total Employees</p>
                            <h3 class="mb-0">{{ \App\Models\User::where('is_active', true)->count() }}</h3>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded">
                            <i class="bi bi-people-fill fs-3 text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @can('view_clients')
            <div class="col-md-3">
                <div class="card stat-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-1">Total Clients</p>
                                <h3 class="mb-0">{{ \App\Models\Client::count() }}</h3>
                            </div>
                            <div class="bg-success bg-opacity-10 p-3 rounded">
                                <i class="bi bi-person-badge fs-3 text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-1">Active Projects</p>
                                <h3 class="mb-0">{{ \App\Models\Project::where('status', 'in_progress')->count() }}</h3>
                            </div>
                            <div class="bg-warning bg-opacity-10 p-3 rounded">
                                <i class="bi bi-kanban fs-3 text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endcan
        <div class="col-md-3">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Pending Leaves</p>
                            <h3 class="mb-0">0</h3>
                        </div>
                        <div class="bg-info bg-opacity-10 p-3 rounded">
                            <i class="bi bi-calendar-check fs-3 text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row g-4">
        <div class="col-md-8">
            <div class="card stat-card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        @can('create_users')
                            <div class="col-md-3"><a href="{{ route('employees.create') }}"
                                    class="btn btn-outline-primary w-100"><i class="bi bi-person-plus"></i> Add Employee</a>
                            </div>
                        @endcan
                        @can('manage_clients')
                            <div class="col-md-3"><a href="{{ route('clients.create') }}"
                                    class="btn btn-outline-success w-100"><i class="bi bi-person-badge"></i> Add Client</a>
                            </div>
                        @endcan
                        @can('manage_projects')
                            <div class="col-md-3"><a href="{{ route('projects.create') }}"
                                    class="btn btn-outline-warning w-100"><i class="bi bi-folder-plus"></i> New Project</a>
                            </div>
                        @endcan
                        <div class="col-md-3"><a href="{{ route('attendances.create') }}"
                                class="btn btn-outline-info w-100"><i class="bi bi-clock"></i> Mark Attendance</a></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">System Info</h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2"><span
                                class="badge badge-gold">{{ auth()->user()->roles->first()->name ?? 'No Role' }}</span><small
                                class="text-muted ms-2">Your Role</small></li>
                        <li class="mb-2"><i class="bi bi-building text-primary"></i><small
                                class="text-muted ms-2">{{ \App\Models\Company::first()->name ?? 'N/A' }}</small></li>
                        <li class="mb-2"><i class="bi bi-calendar-event text-success"></i><small
                                class="text-muted ms-2">{{ now()->format('d M Y') }}</small></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
