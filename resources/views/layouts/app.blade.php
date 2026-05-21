<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>CIMS – Incident Management</title>
    <!-- Bootstrap 5 + Icons + Poppins -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --secondary: #64748b;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --dark: #0f172a;
            --light: #f8fafc;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(145deg, #f1f5f9 0%, #eef2ff 100%);
            color: var(--dark);
            line-height: 1.5;
        }
        /* Navbar – glass effect */
        .navbar {
            background: rgba(255,255,255,0.75);
            backdrop-filter: blur(16px);
            box-shadow: 0 1px 3px rgba(0,0,0,0.03);
            border-bottom: 1px solid rgba(0,0,0,0.05);
            padding: 0.75rem 0;
        }
        .navbar-brand {
            font-weight: 800;
            font-size: 1.6rem;
            letter-spacing: -0.3px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .nav-link {
            font-weight: 500;
            color: #334155 !important;
            border-radius: 2rem;
            padding: 0.5rem 1rem;
            transition: all 0.2s;
        }
        .nav-link:hover {
            background: rgba(99,102,241,0.08);
            color: var(--primary) !important;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            border-radius: 2rem;
            padding: 0.5rem 1.5rem;
            font-weight: 600;
            box-shadow: 0 4px 6px -2px rgba(0,0,0,0.05);
            transition: all 0.2s;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            filter: brightness(1.02);
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
        }
        .card {
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(4px);
            border: 1px solid rgba(0,0,0,0.05);
            border-radius: 1.5rem;
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.03);
            transition: all 0.25s;
        }
        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 25px -8px rgba(0,0,0,0.08);
        }
        .stat-card {
            background: white;
            border-radius: 1.5rem;
            padding: 1.25rem;
            text-align: center;
            border: 1px solid #eef2ff;
            transition: 0.2s;
        }
        .stat-number {
            font-size: 2.2rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--dark), #334155);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            line-height: 1.2;
        }
        .table th {
            background: #f1f5f9;
            font-weight: 600;
            border-bottom: 1px solid #e2e8f0;
        }
        .badge {
            border-radius: 2rem;
            padding: 0.35rem 0.85rem;
            font-weight: 500;
        }
        .notification-dropdown {
            border-radius: 1.25rem;
            border: none;
            box-shadow: 0 20px 25px -12px rgba(0,0,0,0.15);
            width: 360px;
            max-height: 480px;
        }
        footer {
            border-top: 1px solid #e2e8f0;
            margin-top: 3rem;
            padding: 1.5rem;
            text-align: center;
            color: var(--secondary);
            font-size: 0.85rem;
        }
        /* Accessibility: focus outlines */
        a:focus-visible, button:focus-visible, input:focus-visible, select:focus-visible {
            outline: 2px solid var(--primary);
            outline-offset: 2px;
        }
        /* Responsive */
        @media (max-width: 768px) {
            .stat-number { font-size: 1.6rem; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}"><i class="bi bi-shield-check me-2"></i>CIMS</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center gap-1">
                    @auth
                        @if(auth()->user()->isSystemAdmin())
                            <li><a class="nav-link" href="{{ route('system.dashboard') }}"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a></li>
                            <li><a class="nav-link" href="{{ route('system.departments') }}"><i class="bi bi-building me-1"></i>Departments</a></li>
                            <li><a class="nav-link" href="{{ route('system.users') }}"><i class="bi bi-people me-1"></i>Users</a></li>
                        @elseif(auth()->user()->isDeptAdmin())
                            <li><a class="nav-link" href="{{ route('dept.dashboard') }}"><i class="bi bi-ticket-perforated me-1"></i>Dashboard</a></li>
                        @else
                            <li><a class="nav-link" href="{{ route('user.dashboard') }}"><i class="bi bi-grid me-1"></i>My Tickets</a></li>
                            <li><a class="nav-link" href="{{ route('tickets.create') }}"><i class="bi bi-plus-circle me-1"></i>New Report</a></li>
                        @endif
                        <!-- Notifications -->
                        <li class="nav-item dropdown">
                            <a class="nav-link position-relative" href="#" data-bs-toggle="dropdown">
                                <i class="bi bi-bell fs-5"></i>
                                @if(auth()->user()->unreadNotifications->count())
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                        {{ auth()->user()->unreadNotifications->count() }}
                                    </span>
                                @endif
                            </a>
                            <div class="dropdown-menu dropdown-menu-end notification-dropdown p-0">
                                <div class="px-3 py-2 border-bottom bg-light fw-semibold d-flex justify-content-between">
                                    Notifications
                                    <form method="POST" action="{{ route('notifications.markAllRead') }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-link btn-sm p-0 text-decoration-none">Mark all read</button>
                                    </form>
                                </div>
                                <div style="max-height: 360px; overflow-y: auto;">
                                    @forelse(auth()->user()->unreadNotifications as $notif)
                                        <a href="{{ route('tickets.show', $notif->data['ticket_id'] ?? 1) }}" class="dropdown-item border-bottom py-3">
                                            <div class="d-flex">
                                                <div class="flex-shrink-0"><i class="bi bi-chat-dots-fill text-primary"></i></div>
                                                <div class="flex-grow-1 ms-2">
                                                    <strong>{{ $notif->data['title'] ?? 'Update' }}</strong><br>
                                                    <small class="text-secondary">{{ $notif->data['message'] }}</small><br>
                                                    <small class="text-muted">{{ $notif->created_at->diffForHumans() }}</small>
                                                </div>
                                            </div>
                                        </a>
                                    @empty
                                        <div class="dropdown-item text-center text-muted py-4">✨ No new notifications</div>
                                    @endforelse
                                </div>
                            </div>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">{{ Auth::user()->name }}</a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right me-2"></i>Logout</button></form></li>
                            </ul>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>
    <main class="py-5">
        <div class="container">
            @if(session('success'))<div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
            @if(session('error'))<div class="alert alert-danger alert-dismissible fade show"><i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
            @if($errors->any())<div class="alert alert-warning"><i class="bi bi-exclamation-circle me-2"></i>Please correct the errors below.</div>@endif
            @yield('content')
        </div>
    </main>
    <footer>&copy; {{ date('Y') }} CIMS – Incident Management. All rights reserved.</footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
