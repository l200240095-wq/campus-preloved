
<nav class="navbar">
    <div class="container navbar-container">

        <!-- Logo -->
        <a href="{{ url('/') }}" class="logo">
            <span class="logo-icon">CP</span>
            <span>Campus Preloved</span>
        </a>

        <!-- Menu Navigasi -->
        <div class="nav-links">
            <a href="{{ url('/') }}">Beranda</a>
            <a href="{{ url('/produk') }}">Produk</a>
            <a href="{{ url('/kategori') }}">Kategori</a>
        </div>

        <!-- Menu Akun -->
        <div class="nav-account">
            @auth
                <span class="user-name">
                    Halo, {{ auth()->user()->name }}
                </span>
            @else
                <a href="{{ url('/login') }}" class="btn-login">
                    Masuk
                </a>
            @endauth
        </div>

    </div>
</nav>
