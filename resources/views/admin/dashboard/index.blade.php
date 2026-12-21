@extends('layouts.admin')

@section('title', 'Dashboard Admin - Campus Preloved')

@section('content')
<div class="container">
    <section style="padding: 40px 0;">
        <h1>Selamat Datang, {{ Auth::user()->name }}!</h1>

        <p>
            Selamat datang di halaman administrator Campus Preloved.
            Kelola pengguna, produk, dan kategori marketplace melalui
            dashboard ini.
        </p>

        <div style="margin-top: 30px;">
            <h2>Menu Pengelolaan</h2>

            <ul>
                <li><a href="#">Kelola Pengguna</a></li>
                <li><a href="#">Kelola Produk</a></li>
                <li><a href="#">Kelola Kategori</a></li>
            </ul>
        </div>

        <form action="{{ route('logout') }}" method="POST" style="margin-top: 25px;">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </section>
</div>
@endsection
