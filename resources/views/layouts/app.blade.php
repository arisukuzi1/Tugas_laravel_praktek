<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0B1424">
    <title>@yield('title', 'Maison Penthouse')</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="container nav-shell">
            <a class="brand" href="{{ route('home') }}" aria-label="Maison Penthouse, beranda">
                <span class="brand__mark">M</span>
                <span class="brand__word">
                    <strong>MAISON</strong>
                    <small>PENTHOUSE COLLECTION</small>
                </span>
            </a>

            <button class="menu-toggle" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="primary-nav" data-menu-toggle>
                <span></span><span></span>
            </button>

            <nav class="primary-nav" id="primary-nav" aria-label="Navigasi utama">
                <a class="nav-link" href="{{ route('home') }}#collection">Koleksi</a>
                <a class="nav-link" href="{{ route('home') }}#philosophy">Filosofi</a>
                <a class="nav-link" href="{{ route('home') }}#about">Kenali Maison</a>
                @auth
                    <a class="nav-link" href="{{ route('dashboard.index') }}">Studio</a>
                    <a class="nav-link" href="{{ route('profile.edit') }}">Profil</a>
                    <form class="nav-logout" action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="link-underline" type="submit">Keluar</button>
                    </form>
                @else
                    <a class="nav-link" href="{{ route('login') }}">Masuk</a>
                    <a class="btn btn-fill btn-small" href="{{ route('register') }}">Buat akun</a>
                @endauth
            </nav>
        </div>
    </header>

    @if (session('status'))
        <div class="flash container" role="status">{{ session('status') }}</div>
    @endif

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container footer-row">
            <a class="brand brand--footer" href="{{ route('home') }}">
                <span class="brand__mark">M</span>
                <span class="brand__word"><strong>MAISON</strong><small>PENTHOUSE COLLECTION</small></span>
            </a>
            <p>Ruang yang terasa berbeda, tepat di atas kota.</p>
            <span class="footer-copy">© {{ date('Y') }} Maison Penthouse</span>
        </div>
    </footer>

    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
