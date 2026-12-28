@extends('layouts.app')
@section('title', 'Login - Campus Preloved')
@section('polos', 'ya')
@push('styles') <link rel="stylesheet" href="{{ asset('css/auth.css') }}"> @endpush

@section('content')
<div class="auth">
    <div class="auth-intro">
        <img src="{{ asset('images/masuk.png') }}" alt="Ilustrasi">
        <h2>Selamat Datang di Campus Preloved</h2>
        <p>Masuk untuk melanjutkan aktivitas Anda</p>
    </div>
    <div class="auth-form">
        <h1>Login</h1>
        <p>Masuk ke akun Anda</p>
        <form action="{{ route('login.process') }}" method="POST">
            @csrf
            <label for="email">Email Mahasiswa</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            @error('email') <div class="auth-error">{{ $message }}</div> @enderror
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
            <button type="button" class="lihat" data-lihat="password">Lihat / sembunyikan password</button>
            <button type="submit" class="btn">Masuk</button>
        </form>
        <p>Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a></p>
        <p><a href="{{ route('home') }}">← Beranda</a></p>
        <p style="text-align:right"><small><a href="{{ route('admin.login') }}">Login admin</a></small></p>
    </div>
</div>
@endsection