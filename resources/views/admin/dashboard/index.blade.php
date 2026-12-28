@extends('layouts.admin')

@section('title', 'Dashboard Admin - Campus Preloved')

@section('content')
    <section class="dashboard-welcome">
        <h1>Selamat Datang, {{ Auth::user()->name }}!</h1>

        <p>
            Selamat datang di halaman administrator Campus Preloved.
            Kelola pengguna, produk, dan kategori marketplace melalui
            dashboard ini.
        </p>
    </section>

    <section class="dashboard-menu">
        <h2>Menu Pengelolaan</h2>

        <div class="menu-grid">
            <a href="{{ route('admin.users.index') }}" class="menu-card">
                <h3>Kelola Pengguna</h3>
                <p>Kelola akun mahasiswa dan administrator.</p>
            </a>

            <div class="menu-card">
                <h3>Kelola Produk</h3>
                <p>Menu pengelolaan produk marketplace.</p>
                <small>Segera tersedia</small>
            </div>

            <div class="menu-card">
                <h3>Kelola Kategori</h3>
                <p>Menu pengelolaan kategori produk.</p>
                <small>Segera tersedia</small>
            </div>
        </div>
    </section>
@endsection