<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 0; padding: 0; background: #f8fafc; color: #111827; }
        .navbar { background: #1f2937; color: #fff; padding: 1rem 1rem 1.5rem; text-align: center; }
        .navbar-logo { display: inline-flex; flex-direction: column; align-items: center; gap: 0.5rem; margin-bottom: 0.75rem; }
        .navbar-logo img { width: 120px; height: auto; display: block; border-radius: 30px; }
        .navbar-links { display: inline-flex; align-items: center; gap: 1.5rem; flex-wrap: wrap; }
        .navbar a { color: #fff; text-decoration: none; font-weight: 600; }
        .container { max-width: 960px; margin: 2rem auto; padding: 0 1rem; }
        .btn { display: inline-block; padding: 0.5rem 1rem; background: #2563eb; color: #fff; border: none; border-radius: 0.375rem; cursor: pointer; text-decoration: none; }
        .btn-secondary { background: #6b7280; }
        .table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        .table th, .table td { border: 1px solid #d1d5db; padding: 0.75rem; text-align: left; }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: 600; }
        .form-control { width: 100%; padding: 0.5rem; border: 1px solid #d1d5db; border-radius: 0.375rem; }
        .alert { margin-top: 1rem; padding: 1rem; border-radius: 0.375rem; background: #d1fae5; color: #064e3b; }
        form.inline { display: inline; }
    </style>
</head>
<body>
    <header class="navbar">
        <div class="navbar-logo">
            <a href="{{ url('/') }}">
                <img src="/ujianpos/images/logo.png" alt="Logo Ujian POS">
            </a>
            <div class="navbar-links">
                <a href="{{ url('/') }}">Beranda</a>
                <a href="{{ route('suppliers.index') }}">Suplier</a>
                <a href="{{ route('sales.index') }}">Penjualan</a>
            </div>
        </div>
    </header>

    <div class="container">
        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        @yield('content')
    </div>
</body>
</html>
