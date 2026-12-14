<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Modul Pembelajaran' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.css" rel="stylesheet">
    <style>
        body { background:#f4f7fb; color:#24324a; }
        .navbar-brand,.nav-link { font-weight:600; }
        .card { border:0; box-shadow:0 10px 30px rgba(31,78,121,.08); border-radius:16px; }
        .btn-primary { background:#315eb5; border-color:#315eb5; }
        .sidebar { min-height:calc(100vh - 72px); background:#173b73; }
        .sidebar .nav-link { color:#dbe7f8; border-radius:8px; margin:4px 8px; }
        .sidebar .nav-link.active,.sidebar .nav-link:hover { background:#315eb5; color:white; }
        .table th { white-space:nowrap; }
        .cover { width:72px;height:72px;object-fit:cover;border-radius:10px;background:#e9eef7; }
        @media (max-width: 576px) {
            .navbar-brand span:last-child { display:block; }
            .navbar-brand strong { font-size:.68rem !important; }
            .navbar-brand small { font-size:.48rem !important; }
            .navbar-brand { margin-right:.35rem !important; }
            .public-nav .nav-link { padding:.35rem .22rem; font-size:.68rem; }
            .public-nav .btn { padding:.35rem .42rem; font-size:.68rem; white-space:nowrap; }
            .public-nav { flex-wrap:nowrap; }
        }
    </style>
</head>
<body>
    @yield('body')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.js"></script>
    @stack('scripts')
</body>
</html>
