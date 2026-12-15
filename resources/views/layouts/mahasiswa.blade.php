
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard Mahasiswa - Campus Preloved')</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <header class="navbar">
        <div class="container navbar-container">
            <a href="{{ url('/mahasiswa/dashboard') }}" class="logo">
                <span class="logo-icon">CP</span>
                <span>Campus Preloved</span>
            </a>

            <nav class="nav-links">
                <a href="{{ url('/') }}">Beranda</a>
                <a href="{{ url('/produk') }}">Produk</a>
                <a href="{{ url('/mahasiswa/produk-saya') }}">Produk Saya</a>
                <a href="{{ url('/mahasiswa/dashboard') }}">Dashboard</a>
            </nav>

            <div class="nav-account">
                <span class="user-name">
                    Halo, {{ auth()->user()->name ?? 'Mahasiswa' }}
                </span>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2026 Campus Preloved. Marketplace Barang Preloved Mahasiswa.</p>
        </div>
    </footer>

</body>
</html>
