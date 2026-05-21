<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CIMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f0f4ff 0%, #e0e7ff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 1rem;
        }
        .auth-card {
            background: rgba(255,255,255,0.92);
            backdrop-filter: blur(12px);
            border-radius: 2.5rem;
            box-shadow: 0 25px 45px -12px rgba(0,0,0,0.25);
            max-width: 460px;
            width: 100%;
            padding: 2rem 2rem 2.2rem;
            transition: 0.2s;
        }
        .auth-logo i {
            font-size: 3rem;
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .auth-logo h1 {
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: -0.5px;
            margin: 0.5rem 0 0;
        }
        .btn-primary {
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            border: none;
            border-radius: 2rem;
            padding: 0.7rem;
            font-weight: 600;
            width: 100%;
        }
        .form-control {
            border-radius: 1rem;
            border: 1px solid #e2e8f0;
            padding: 0.7rem 1rem;
        }
        .form-control:focus {
            box-shadow: 0 0 0 3px rgba(99,102,241,0.2);
            border-color: #6366f1;
        }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="auth-logo text-center mb-4">
            <i class="bi bi-shield-check"></i>
            <h1>CIMS</h1>
            <p class="text-muted">Incident Management System</p>
        </div>
        @yield('content')
    </div>
</body>
</html>
