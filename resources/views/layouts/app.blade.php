<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Catalog Produse')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; color: #333; }
        header { background: #1a1a2e; color: #fff; padding: 1rem 2rem; display: flex; align-items: center; justify-content: space-between; }
        header h1 { font-size: 1.4rem; letter-spacing: .5px; }
        header nav a { color: #a0c4ff; text-decoration: none; margin-left: 1.5rem; font-size: .95rem; transition: color .2s; }
        header nav a:hover { color: #fff; }
        .container { max-width: 1100px; margin: 2rem auto; padding: 0 1rem; }
        .alert { padding: .85rem 1.2rem; border-radius: 6px; margin-bottom: 1.2rem; font-size: .93rem; }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #6ee7b7; }
        .alert-error   { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
        .btn { display: inline-block; padding: .5rem 1.1rem; border-radius: 6px; font-size: .9rem; text-decoration: none; cursor: pointer; border: none; transition: background .2s, transform .1s; }
        .btn:active { transform: scale(.97); }
        .btn-primary  { background: #3b82f6; color: #fff; }
        .btn-primary:hover { background: #2563eb; }
        .btn-warning  { background: #f59e0b; color: #fff; }
        .btn-warning:hover { background: #d97706; }
        .btn-danger   { background: #ef4444; color: #fff; }
        .btn-danger:hover { background: #dc2626; }
        .btn-secondary { background: #6b7280; color: #fff; }
        .btn-secondary:hover { background: #4b5563; }
    </style>
</head>
<body>
<header>
    <h1>🛒 Catalog Produse</h1>
    <nav>
        <a href="{{ route('produse.index') }}">Lista</a>
        <a href="{{ route('produse.create') }}">+ Produs nou</a>
        <a href="{{ route('produse.api') }}" target="_blank">API JSON</a>
    </nav>
</header>

<div class="container">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-error">
            <ul style="padding-left:1rem">
                @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</div>
</body>
</html>
