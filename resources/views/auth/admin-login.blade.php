@extends('layouts.app')
@section('title', 'Login Admin - Campus Preloved')
@section('polos', 'ya')
@push('styles') <link rel="stylesheet" href="{{ asset('css/auth.css') }}"> @endpush

@section('content')
<div class="auth tunggal">
    <div class="auth-form">
        <h1>Login Admin</h1>
        <p>Khusus pengelola website</p>
        <form action="{{ route('admin.login.process') }}" method="POST">
            @csrf
            <label for="email">Email Admin</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            @error('email') <div class="auth-error">{{ $message }}</div> @enderror
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
            <button type="submit" class="btn">MASUK</button>
        </form>
        <p><a href="{{ route('login') }}">← Login mahasiswa</a></p>
    </div>
</div>
@endsection