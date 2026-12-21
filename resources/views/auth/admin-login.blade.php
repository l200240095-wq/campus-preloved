@extends('layouts.app')

@section('title', 'Login Admin - Campus Preloved')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endpush

@section('content')
<div class="auth-page">
    <div class="auth-container">

        <div class="auth-intro">
            <h2>Administrator Campus Preloved</h2>
            <p>
                Halaman khusus administrator untuk mengelola
                pengguna, produk, kategori, dan aktivitas
                marketplace Campus Preloved.
            </p>
        </div>

        <div class="auth-form">
            <h1>Login Admin</h1>
            <p class="auth-subtitle">Masuk ke panel administrator</p>

            @if ($errors->any())
                <div class="auth-alert">
                    Email atau password admin tidak sesuai.
                </div>
            @endif

            <form action="{{ route('admin.login.process') }}" method="POST">
                @csrf

                <div class="auth-group">
                    <label for="email">Email Admin</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email admin"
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
                        placeholder="Masukkan password admin"
                        required
                    >
                    @error('password')
                        <div class="auth-error">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="auth-button">
                    Masuk sebagai Admin
                </button>
            </form>

            <div class="auth-footer">
                <a href="{{ route('login') }}">Kembali ke Login Mahasiswa</a>
            </div>
        </div>

    </div>
</div>
@endsection
