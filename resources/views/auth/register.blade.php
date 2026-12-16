@extends('layouts.app')

@section('title', 'Daftar Akun - Campus Preloved')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endpush

@section('content')
<div class="auth-page">
    <div class="auth-container">

        <div class="auth-intro">
            <h2>Bergabung dengan Campus Preloved</h2>
            <p>
                Jadilah bagian dari komunitas mahasiswa yang peduli
                lingkungan dengan menjual dan menemukan barang preloved
                yang masih bermanfaat.
            </p>
        </div>

        <div class="auth-form">
            <h1>Daftar Akun</h1>
            <p class="auth-subtitle">Daftar sebagai mahasiswa</p>

            @if ($errors->any())
                <div class="auth-alert">
                    Terdapat kesalahan pada data yang kamu masukkan.
                </div>
            @endif

            <form action="{{ route('register.store') }}" method="POST">
                @csrf

                <div class="auth-group">
                    <label for="name">Nama Lengkap</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap"
                        required
                    >
                    @error('name')
                        <div class="auth-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="auth-group">
                    <label for="email">Email</label>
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
                    <label for="no_whatsapp">Nomor WhatsApp</label>
                    <input
                        type="tel"
                        id="no_whatsapp"
                        name="no_whatsapp"
                        value="{{ old('no_whatsapp') }}"
                        placeholder="Contoh: 081234567890"
                    >
                    @error('no_whatsapp')
                        <div class="auth-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="auth-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        required
                    >
                    @error('password')
                        <div class="auth-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="auth-group">
                    <label for="password_confirmation">
                        Konfirmasi Password
                    </label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi password"
                        required
                    >
                </div>

                <button type="submit" class="auth-button">
                    Daftar
                </button>
            </form>

            <div class="auth-footer">
                Sudah punya akun?
                <a href="{{ route('login') }}">Login di sini</a>
            </div>
        </div>

    </div>
</div>
@endsection
