@extends('layouts.admin')

@section('title', 'Tambah Pengguna - Campus Preloved')

@section('content')
    <h1>Tambah Pengguna</h1>

    <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf

        <div>
            <label for="name">Nama</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                required
            >
            @error('name')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                required
            >
            @error('email')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="no_whatsapp">No. WhatsApp</label>
            <input
                type="text"
                id="no_whatsapp"
                name="no_whatsapp"
                value="{{ old('no_whatsapp') }}"
            >
            @error('no_whatsapp')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="role">Role</label>
            <select id="role" name="role" required>
                <option value="mahasiswa" @selected(old('role', 'mahasiswa') === 'mahasiswa')>
                    Mahasiswa
                </option>
                <option value="admin" @selected(old('role') === 'admin')>
                    Admin
                </option>
            </select>
            @error('role')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                required
            >
            @error('password')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation">Konfirmasi Password</label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                required
            >
        </div>

        <button type="submit">Simpan Pengguna</button>
        <a href="{{ route('admin.users.index') }}">Batal</a>
    </form>
@endsection
