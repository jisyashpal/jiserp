<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'JIS HRMS')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --sidebar-width: 250px;
            --primary-dark: #1a1d29;
            --primary-gold: #d4af37;
            --sidebar-bg: #2c2f3f
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f6f9
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--sidebar-bg) 0%, var(--primary-dark) 100%);
            color: #fff;
            z-index: 1000;
            overflow-y: auto;
            box-shadow: 4px 0 10px rgba(0, 0, 0, .1)
        }

        .sidebar-header {
            padding: 1.5rem 1rem;
            background: var(--primary-dark);
            border-bottom: 2px solid var(--primary-gold)
        }

        .sidebar-logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--primary-gold);
            text-decoration: none
        }

        .sidebar-menu .nav-link {
            color: rgba(255, 255, 255, .8);
            padding: .75rem 1.5rem;
            border-left: 3px solid transparent;
            transition: all .3s
        }

        .sidebar-menu .nav-link:hover,
        .sidebar-menu .nav-link.active {
            color: var(--primary-gold);
            background: rgba(212, 175, 55, .1);
            border-left-color: var(--primary-gold)
        }

        .sidebar-menu .nav-link i {
            width: 24px;
            margin-right: 10px
        }

        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh
        }

        .top-header {
            background: #fff;
            height: 60px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, .08);
            display: flex;
            align-items: center;
            padding: 0 2rem;
            position: sticky;
            top: 0;
            z-index: 999
        }

        .user-menu {
            margin-left: auto
        }

        .stat-card {
            border-radius: 8px;
            border: none;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .08);
            transition: transform .2s
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, .12)
        }

        .badge-gold {
            background: var(--primary-gold);
            color: var(--primary-dark)
        }
    </style>
    @stack('styles')
</head>

<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <a href="{{ route('dashboard') }}" class="sidebar-logo text-decoration-none">
                <i class="bi bi-briefcase-fill"></i> JIS HRMS
            </a>
        </div>
        <nav class="sidebar-menu">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                        href="{{ route('dashboard') }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                @role('Super Admin')
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('roles.*') ? 'active' : '' }}"
                            href="{{ route('roles.index') }}"><i class="bi bi-shield-lock"></i> Roles & Permissions</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('login-activities.*') ? 'active' : '' }}"
                            href="{{ route('login-activities.index') }}"><i class="bi bi-clock-history"></i> Login
                            Activity</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}"
                            href="{{ route('settings.index') }}"><i class="bi bi-gear"></i> Settings</a></li>
                @endrole
                @role('Super Admin|HR Manager')
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('employees.*') ? 'active' : '' }}"
                            href="{{ route('employees.index') }}"><i class="bi bi-people-fill"></i> Employees</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('departments.*') ? 'active' : '' }}"
                            href="{{ route('departments.index') }}"><i class="bi bi-building"></i> Departments</a></li>
                @endrole
                @can('view_clients')
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('clients.*') ? 'active' : '' }}"
                            href="{{ route('clients.index') }}"><i class="bi bi-person-badge"></i> Clients</a></li>
                @endcan
                @can('view_projects')
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('projects.*') ? 'active' : '' }}"
                            href="{{ route('projects.index') }}"><i class="bi bi-kanban"></i> Projects</a></li>
                @endcan
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('attendances.*') ? 'active' : '' }}"
                        href="{{ route('attendances.index') }}"><i class="bi bi-clock-history"></i> Attendance</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('leaves.*') ? 'active' : '' }}"
                        href="{{ route('leaves.index') }}"><i class="bi bi-calendar-check"></i> Leaves</a></li>
                @can('view_all_salaries')
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('payroll.*') ? 'active' : '' }}"
                            href="{{ route('payroll.index') }}"><i class="bi bi-cash-stack"></i> Payroll</a></li>
                @endcan
                @can('view_ledgers')
                    <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-journal-text"></i> Ledgers</a>
                    </li>
                @endcan
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('expenses.*') ? 'active' : '' }}"
                        href="{{ route('expenses.index') }}"><i class="bi bi-receipt"></i> Expenses</a></li>
            </ul>
        </nav>
    </div>
    <div class="main-content">
        <header class="top-header">
            <h5 class="mb-0">@yield('page_title', 'Dashboard')</h5>
            <div class="user-menu">
                <div class="dropdown">
                    <button class="btn btn-link text-dark dropdown-toggle text-decoration-none"
                        data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle fs-5"></i> {{ auth()->user()->name ?? 'User' }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#"><i class="bi bi-person"></i> Profile</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger"><i
                                        class="bi bi-box-arrow-right"></i> Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>
        <main class="p-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button
                        type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            @endif
            @yield('content')
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>
