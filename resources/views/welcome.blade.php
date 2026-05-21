<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CIMS – Incident Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(145deg, #f9faff 0%, #eef2ff 100%);
            overflow-x: hidden;
        }
        .glass-nav {
            background: rgba(255,255,255,0.75);
            backdrop-filter: blur(16px);
            box-shadow: 0 1px 3px rgba(0,0,0,0.03);
            padding: 0.75rem 0;
        }
        .navbar-brand {
            font-weight: 800;
            font-size: 1.6rem;
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .btn-outline-light-custom {
            border-radius: 2rem;
            padding: 0.5rem 1.5rem;
            border: 1px solid #6366f1;
            color: #6366f1;
            background: transparent;
            font-weight: 500;
            transition: 0.2s;
        }
        .btn-outline-light-custom:hover {
            background: #6366f1;
            color: white;
        }
        .btn-gradient {
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            border: none;
            border-radius: 2rem;
            padding: 0.5rem 1.5rem;
            color: white;
            font-weight: 500;
            transition: 0.2s;
        }
        .btn-gradient:hover {
            transform: translateY(-2px);
            filter: brightness(1.02);
        }
        .hero {
            min-height: 90vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            position: relative;
        }
        .hero::before {
            content: '';
            position: absolute;
            width: 150%;
            height: 150%;
            background: radial-gradient(circle, rgba(99,102,241,0.06) 0%, transparent 70%);
            animation: rotate 25s linear infinite;
            z-index: 0;
        }
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 800px;
        }
        .hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #0f172a, #334155);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .feature-card {
            background: white;
            border-radius: 1.8rem;
            padding: 1.8rem;
            transition: all 0.3s;
            border: 1px solid rgba(0,0,0,0.03);
            height: 100%;
            text-align: center;
        }
        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 30px -12px rgba(0,0,0,0.1);
        }
        .feature-icon {
            font-size: 2.8rem;
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 1rem;
        }
        footer {
            text-align: center;
            padding: 1.5rem;
            color: #64748b;
            font-size: 0.85rem;
            border-top: 1px solid rgba(0,0,0,0.05);
        }
        @media (max-width: 768px) {
            .hero h1 { font-size: 2.2rem; }
        }
    </style>
</head>
<body>
    <nav class="glass-nav navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="/"><i class="bi bi-shield-check me-2"></i>CIMS</a>
            <div class="ms-auto">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn-gradient">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn-outline-light-custom me-2">Login</a>
                        <a href="{{ route('register') }}" class="btn-gradient">Register</a>
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <div class="hero">
        <div class="hero-content">
            <div class="mb-4">
                <i class="bi bi-shield-check" style="font-size: 4.5rem; color: #6366f1;"></i>
            </div>
            <h1>Complaints & Incident Management</h1>
            <p class="lead text-secondary my-3">Centralized, transparent, and fast resolution for your organization.</p>
            <div class="d-flex gap-3 justify-content-center">
                <a href="{{ route('register') }}" class="btn-gradient px-4 py-2">Get Started <i class="bi bi-arrow-right ms-2"></i></a>
                <a href="#features" class="btn-outline-light-custom px-4 py-2">Learn More</a>
            </div>
        </div>
    </div>

    <div class="container py-5" id="features">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="bi bi-send"></i></div>
                    <h5 class="fw-bold">Easy Reporting</h5>
                    <p class="text-muted">Submit incidents in seconds, attach files, track progress in real time.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="bi bi-bell"></i></div>
                    <h5 class="fw-bold">Real‑time Notifications</h5>
                    <p class="text-muted">In‑app & email alerts for every update, so nothing gets missed.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon"><i class="bi bi-bar-chart-steps"></i></div>
                    <h5 class="fw-bold">Analytics & Oversight</h5>
                    <p class="text-muted">System admins get full visibility, reporting, and department insights.</p>
                </div>
            </div>
        </div>
    </div>

    <footer>
        &copy; {{ date('Y') }} CIMS – Complaints & Incident Management System. All rights reserved.
    </footer>
</body>
</html>
