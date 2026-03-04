<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Marketplace Katering')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --primary: #f97316;
            --primary-dark: #ea580c;
        }
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .navbar-brand span { color: var(--primary); }
        .btn-primary, .bg-primary { background-color: var(--primary) !important; border-color: var(--primary) !important; }
        .btn-primary:hover { background-color: var(--primary-dark) !important; }
        .text-primary { color: var(--primary) !important; }
        .sidebar { min-height: 100vh; background: #1e293b; }
        .sidebar .nav-link { color: #94a3b8; padding: .6rem 1.2rem; border-radius: .375rem; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #fff; background: var(--primary); }
        .sidebar .nav-link i { width: 1.4rem; }
        .card { border: none; box-shadow: 0 1px 6px rgba(0,0,0,.08); border-radius: .75rem; }
        .stat-card { border-left: 4px solid var(--primary); }
        .badge-status-pending   { background-color: #fbbf24; color: #fff; }
        .badge-status-confirmed { background-color: #60a5fa; color: #fff; }
        .badge-status-preparing { background-color: #a78bfa; color: #fff; }
        .badge-status-delivered { background-color: #34d399; color: #fff; }
        .badge-status-cancelled { background-color: #f87171; color: #fff; }
        .hero-section { background: linear-gradient(135deg, #f97316 0%, #dc2626 100%); }
        .merchant-card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(0,0,0,.12); transition: all .3s; }
        @media (max-width: 768px) {
            .sidebar { min-height: auto; }
        }
    </style>
    @stack('styles')
</head>
<body>
    @yield('body')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
