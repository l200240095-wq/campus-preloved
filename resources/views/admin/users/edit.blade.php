```blade
@extends('layouts.admin')

@section('title', 'Edit Pengguna - Campus Preloved')

@section('content')
    <div class="form-container">
        <h1>Edit Pengguna</h1>
        <p>Perbarui informasi akun pengguna Campus Preloved.</p>

        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Nama</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $user->name) }}"
                    required
                >
                @error('name')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $user->email) }}"
                    required
                >
                @error('email')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="no_whatsapp">No. WhatsApp</label>
                <input
                    type="text"
                    id="no_whatsapp"
                    name="no_whatsapp"
                    value="{{ old('no_whatsapp', $user->no_whatsapp) }}"
                >
                @error('no_whatsapp')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="role">Role</label>
                <select id="role" name="role" required>
                    <option value="mahasiswa" @selected(old('role', $user->role) === 'mahasiswa')>
                        Mahasiswa
                    </option>
                    <option value="admin" @selected(old('role', $user->role) === 'admin')>
                        Admin
                    </option>
                </select>
                @error('role')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password Baru (Opsional)</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Kosongkan jika tidak ingin mengubah password"
                >
                @error('password')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password Baru</label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                >
            </div>

            <div class="form-actions">
                <button type="submit" class="save-button">
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.users.index') }}" class="cancel-button">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
```