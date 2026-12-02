<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Magyar nevek</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
        }

        .nev-kartya {
            transition: transform 0.15s;
        }

        .nev-kartya:hover {
            transform: translateY(-3px);
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('index') }}">Magyar nevek</a>
            <span class="navbar-text text-white-50">Magyarnevek.hu API kliens</span>
        </div>
    </nav>

    <main class="container flex-grow-1">
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-white border-top py-3 mt-5">
        <div class="container text-center text-muted small">
            Az adatok forrása: <a href="https://magyarnevek.hu" target="_blank">magyarnevek.hu</a>
        </div>
    </footer>
</body>
</html>
