<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Blog</title>
    {{-- Google Fonts per un tocco professionale --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }
        .navbar { box-shadow: 0 2px 4px rgba(0,0,0,.05); }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-5">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">BLOG.OS</a>
            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('posts.index') }}">Tutti i Post</a>
                <a class="btn btn-primary btn-sm ms-lg-3" href="{{ route('posts.create') }}">Nuovo Post</a>
            </div>
        </div>
    </nav>

    <div class="container">
        {{ $slot }}
    </div>

    <footer class="py-4 text-center text-muted">
        <small>&copy; {{ date('Y') }} - Progetto Modelli e Migrazioni</small>
    </footer>
</body>
</html>