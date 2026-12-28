
<nav class="navbar">
    <div class="container navbar-container">

        <!-- Logo -->
        <a href="{{ url('/') }}" class="logo">
            <span class="logo-icon">CP</span>
            <span>Campus Preloved</span>
        </a>

        <!-- Menu Navigasi -->
        <div class="nav-links">
            <a href="{{ route('home') }}">Beranda</a>

            @auth
                @if (auth()->user()->role === 'mahasiswa')
                    <a href="{{ route('mahasiswa.produk.index') }}">Produk</a>
                    <a href="{{ route('mahasiswa.dashboard') }}">Dashboard</a>
                @elseif (auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                    <a href="{{ route('admin.kategori.index') }}">Kategori</a>
                @endif
            @else
                <a href="{{ route('login') }}">Produk</a>
            @endauth
        </div>

        <!-- Menu Akun -->
        <div class="nav-account">
            @auth
                <span class="user-name">
                    Halo, {{ auth()->user()->name }}
                </span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-login">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn-login">
                    Masuk
                </a>
            @endauth
        </div>

    </div>
</nav>
