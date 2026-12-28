@php
    $menuKategori = \App\Models\Category::orderBy('nama_kategori')->get();
    $role = auth()->user()?->role;
    $katalog = $role === 'mahasiswa' ? route('mahasiswa.produk.index') : route('home');
@endphp

<header class="navbar">
    <div class="container nav-wrap">
        <a href="{{ route('home') }}" class="logo"><img src="{{ asset('images/logo.png') }}" alt="Campus Preloved"></a>
        <button type="button" class="hamburger" aria-label="Buka menu">☰</button>

        <div class="menu">
            <nav>
                @if ($role === 'admin')
                    <a href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                @elseif ($role === 'mahasiswa')
                    <a href="{{ route('mahasiswa.dashboard') }}" @class(['aktif' => request()->routeIs('mahasiswa.dashboard')])>Beranda</a>
                    <a href="{{ route('mahasiswa.produk.create') }}" @class(['aktif' => request()->routeIs('mahasiswa.produk.create')])>Jual Barang</a>
                    <a href="{{ route('mahasiswa.produk-saya') }}" @class(['aktif' => request()->routeIs('mahasiswa.produk-saya')])>Produk Saya</a>
                    <a href="{{ route('mahasiswa.profil.edit') }}" @class(['aktif' => request()->routeIs('mahasiswa.profil.*')])>Profil Saya</a>
                @else
                    <a href="{{ route('home') }}" class="aktif">Beranda</a>
                    <a href="{{ route('home') }}#katalog">Produk</a>
                    <details class="dropdown">
                        <summary>Kategori ▾</summary>
                        <div>
                            @forelse ($menuKategori as $item)
                                <a href="{{ route('home', ['kategori' => $item->id]) }}#katalog">{{ $item->nama_kategori }}</a>
                            @empty
                                <span>Belum ada kategori</span>
                            @endforelse
                        </div>
                    </details>
                    <a href="#tentang">Tentang</a>
                @endif
            </nav>

            @if ($role !== 'admin')
                <form action="{{ $katalog }}" class="nav-search">
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="🔍 Cari produk">
                </form>
            @endif

            @auth
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-gelap">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline">Login</a>
                <a href="{{ route('register') }}" class="btn">Daftar</a>
            @endauth
        </div>
    </div>
</header>