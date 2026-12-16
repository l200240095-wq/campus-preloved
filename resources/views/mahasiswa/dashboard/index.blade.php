@extends('layouts.mahasiswa')

@section('title', 'Dashboard Mahasiswa - Campus Preloved')

@section('content')
<div class="container">
    <section style="padding: 40px 0;">
        <h1>Selamat Datang, {{ Auth::user()->name }}!</h1>

        <p>
            Selamat datang di dashboard mahasiswa Campus Preloved.
            Temukan barang preloved yang kamu butuhkan atau jual
            barang yang sudah tidak digunakan.
        </p>

        <div style="margin-top: 30px;">
            <h2>Menu Mahasiswa</h2>

            <p>Kelola aktivitasmu melalui menu berikut:</p>

            <ul>
                <li><a href="{{ route('home') }}">Jelajahi Marketplace</a></li>
                <li><a href="#">Produk Saya</a></li>
                <li><a href="#">Jual Barang</a></li>
                <li><a href="#">Profil Saya</a></li>
            </ul>
        </div>

        <form action="{{ route('logout') }}" method="POST" style="margin-top: 25px;">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </section>
</div>
@endsection
