@extends('layouts.app')

@section('title', 'Login Mahasiswa - Campus Preloved')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endpush

@section('content')
<div class="auth-page">
    <div class="auth-container">

        <div class="auth-intro">
            <h2>Selamat Datang di Campus Preloved</h2>
            <p>
                Masuk untuk melanjutkan aktivitasmu.
                Temukan barang preloved yang kamu butuhkan
                dan berikan kesempatan kedua untuk barang yang masih layak.
            </p>
        </div>

        <div class="auth-form">
            <h1>Login</h1>
            <p class="auth-subtitle">Masuk ke akun mahasiswa kamu</p>

            @if ($errors->any())
                <div class="auth-alert">
                    Email atau password tidak sesuai.
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST">
                @csrf

                <div class="auth-group">
                    <label for="email">Email Mahasiswa</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email"
                        required
                    >
                    @error('email')
                        <div class="auth-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="auth-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        required
                    >
                    @error('password')
                        <div class="auth-error">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="auth-button">
                    Masuk
                </button>
            </form>

            <div class="auth-footer">
                Belum punya akun?
                <a href="{{ route('register') }}">Daftar di sini</a>
            </div>
        </div>

    </div>
</div>
@endsection
