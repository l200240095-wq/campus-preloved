@extends('layouts.app')
@section('title', 'Daftar - Campus Preloved')
@section('polos', 'ya')
@push('styles') <link rel="stylesheet" href="{{ asset('css/auth.css') }}"> @endpush

@section('content')
<div class="auth">
    <div class="auth-intro">
        <img src="{{ asset('images/daftar.png') }}" alt="Ilustrasi">
        <h2>Bergabung dengan Campus Preloved</h2>
        <p>Jadilah bagian dari komunitas mahasiswa yang peduli lingkungan</p>
    </div>
    <div class="auth-form">
        <h1>Daftar Akun</h1>
        <form action="{{ route('register.store') }}" method="POST">
            @csrf
            @foreach ([
                'name' => ['Nama Lengkap', 'text'],
                'email' => ['Email', 'email'],
                'no_whatsapp' => ['Nomor WhatsApp', 'tel'],
                'password' => ['Password', 'password'],
                'password_confirmation' => ['Konfirmasi Password', 'password'],
            ] as $field => [$label, $tipe])
                <label for="{{ $field }}">{{ $label }}</label>
                <input type="{{ $tipe }}" id="{{ $field }}" name="{{ $field }}" required
                       value="{{ $tipe === 'password' ? '' : old($field) }}">
                @error($field) <div class="auth-error">{{ $message }}</div> @enderror
            @endforeach
            <button type="submit" class="btn">Daftar</button>
        </form>
        <p>Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a></p>
    </div>
</div>
@endsection