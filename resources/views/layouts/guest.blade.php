<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Perpus Digital') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            background: #0f172a;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        /* Animated background */
        .bg-animated {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            z-index: 0;
        }
        .bg-blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.15;
            animation: float 8s ease-in-out infinite;
        }
        .bg-blob-1 {
            width: 400px; height: 400px;
            background: #1d4ed8;
            top: -100px; left: -100px;
            animation-delay: 0s;
        }
        .bg-blob-2 {
            width: 350px; height: 350px;
            background: #7c3aed;
            bottom: -80px; right: -80px;
            animation-delay: 3s;
        }
        .bg-blob-3 {
            width: 250px; height: 250px;
            background: #0ea5e9;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            animation-delay: 5s;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-30px) scale(1.05); }
        }

        /* Grid pattern */
        .bg-grid {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background-image:
                linear-gradient(rgba(99,102,241,.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(99,102,241,.03) 1px, transparent 1px);
            background-size: 40px 40px;
            z-index: 0;
        }

        /* Card */
        .auth-wrapper {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 440px;
            padding: 16px;
        }

        .auth-card {
            background: rgba(30, 41, 59, 0.8);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(99,102,241,.2);
            border-radius: 20px;
            padding: 36px 40px;
            box-shadow: 0 25px 50px rgba(0,0,0,.5);
        }

        /* Logo */
        .auth-logo {
            text-align: center;
            margin-bottom: 28px;
        }
        .logo-icon {
            width: 56px; height: 56px;
            background: linear-gradient(135deg, #1d4ed8, #7c3aed);
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 12px;
            box-shadow: 0 8px 20px rgba(99,102,241,.3);
        }
        .logo-icon i { color: #fff; font-size: 26px; }
        .logo-title { font-size: 20px; font-weight: 700; color: #f1f5f9; }
        .logo-sub { font-size: 12px; color: #64748b; margin-top: 2px; }

        /* Form */
        .auth-title { font-size: 15px; font-weight: 600; color: #e2e8f0; margin-bottom: 4px; }
        .auth-sub   { font-size: 12px; color: #475569; margin-bottom: 24px; }

        label {
            font-size: 12.5px;
            font-weight: 500;
            color: #94a3b8;
            display: block;
            margin-bottom: 6px;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            background: rgba(15,23,42,.6) !important;
            border: 1px solid #334155 !important;
            color: #e2e8f0 !important;
            border-radius: 10px !important;
            padding: 10px 14px !important;
            font-size: 13px !important;
            transition: border-color .2s, box-shadow .2s;
            outline: none;
        }
        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus {
            border-color: #6366f1 !important;
            box-shadow: 0 0 0 3px rgba(99,102,241,.15) !important;
        }
        input::placeholder { color: #475569 !important; }

        /* Checkbox */
        input[type="checkbox"] {
            width: 14px; height: 14px;
            accent-color: #6366f1;
        }

        /* Button */
        .btn-auth {
            width: 100%;
            background: linear-gradient(135deg, #1d4ed8, #7c3aed);
            border: none;
            border-radius: 10px;
            padding: 11px;
            font-size: 13.5px;
            font-weight: 600;
            color: #fff;
            cursor: pointer;
            transition: opacity .2s, transform .2s;
            box-shadow: 0 4px 15px rgba(99,102,241,.3);
        }
        .btn-auth:hover { opacity: .9; transform: translateY(-1px); }

        /* Links */
        a { color: #818cf8 !important; font-size: 12.5px; text-decoration: none !important; }
        a:hover { color: #a5b4fc !important; }

        /* Divider */
        .auth-divider {
            border: none;
            border-top: 1px solid #1e293b;
            margin: 20px 0;
        }

        /* Error */
        .text-danger, .invalid-feedback { font-size: 11.5px !important; color: #f87171 !important; }
        .is-invalid { border-color: #f87171 !important; }

        /* Alert */
        .alert-info {
            background: #1e3a5f;
            border: 1px solid #1d4ed8;
            color: #93c5fd;
            border-radius: 8px;
            font-size: 12px;
            padding: 10px 14px;
        }
    </style>
</head>
<body>

<div class="bg-animated">
    <div class="bg-blob bg-blob-1"></div>
    <div class="bg-blob bg-blob-2"></div>
    <div class="bg-blob bg-blob-3"></div>
</div>
<div class="bg-grid"></div>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-logo">
            <div class="logo-icon">
                <i class="bi bi-book-half"></i>
            </div>
            <div class="logo-title">Perpus Digital</div>
            <div class="logo-sub">Sistem Informasi Perpustakaan</div>
        </div>

        {{ $slot }}
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>