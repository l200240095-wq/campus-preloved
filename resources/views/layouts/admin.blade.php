
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin - Campus Preloved')</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

@stack('styles')
</head>
<body>

    <header class="navbar" style="background-color: #214662;">
        <div class="container navbar-container">
            <a href="{{ url('/admin/dashboard') }}" class="logo" style="color: #FFFFFF;">
                <span class="logo-icon" style="background-color: #B4C4D0; color: #214662;">CP</span>
                <span>Campus Preloved Admin</span>
            </a>

            <nav class="nav-links">
                <a href="{{ url('/admin/dashboard') }}" style="color: #FFFFFF;">Dashboard</a>
                <a href="{{ url('/admin/pengguna') }}" style="color: #FFFFFF;">Pengguna</a>
                <a href="{{ url('/admin/produk') }}" style="color: #FFFFFF;">Produk</a>
                <a href="{{ url('/admin/kategori') }}" style="color: #FFFFFF;">Kategori</a>
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2026 Campus Preloved. Administrator Panel.</p>
        </div>
    </footer>

</body>
</html>
