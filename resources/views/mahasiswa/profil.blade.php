@extends('layouts.mahasiswa')

@section('title', 'Profil Saya - Campus Preloved')

@section('content')
    <div class="container">
        <h1>Profil Saya</h1>

        <form action="{{ route('mahasiswa.profil.update') }}" method="POST">
            @csrf
            @method('PUT')

            @foreach (['name' => 'Nama', 'email' => 'Email', 'no_whatsapp' => 'Nomor WhatsApp'] as $field => $label)
                <label for="{{ $field }}">{{ $label }}</label>
                <input type="text" id="{{ $field }}" name="{{ $field }}"
                       value="{{ old($field, $user->$field) }}" required>
                @error($field) <p class="error">{{ $message }}</p> @enderror
            @endforeach

            <h2>Ganti Password (opsional)</h2>
            @foreach (['current_password' => 'Password lama', 'password' => 'Password baru', 'password_confirmation' => 'Ulangi password baru'] as $field => $label)
                <label for="{{ $field }}">{{ $label }}</label>
                <input type="password" id="{{ $field }}" name="{{ $field }}">
                @error($field) <p class="error" style="color:#A83232">{{ $message }}</p> @enderror
            @endforeach

            <p><button type="submit">Simpan Profil</button></p>
        </form>
    </div>
@endsection