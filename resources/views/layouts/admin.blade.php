<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - Campus Preloved')</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <script src="{{ asset('js/halaman.js') }}" defer></script>
</head>
<body>
    <aside class="sidebar">
        <img src="{{ asset('images/logo-putih.png') }}" alt="Campus Preloved">
        <a href="{{ route('admin.dashboard') }}" @class(['aktif' => request()->routeIs('admin.dashboard')])>🏠 Dashboard</a>
        <a href="{{ route('admin.users.index') }}" @class(['aktif' => request()->routeIs('admin.users.*')])>👥 Kelola Pengguna</a>
        <a href="{{ route('admin.produk.index') }}" @class(['aktif' => request()->routeIs('admin.produk.*')])>📦 Kelola Produk</a>
        <a href="{{ route('admin.kategori.index') }}" @class(['aktif' => request()->routeIs('admin.kategori.*')])>🗂️ Kelola Kategori</a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </aside>

    <main class="admin-main">
        @yield('content')
    </main>
</body>
</html>