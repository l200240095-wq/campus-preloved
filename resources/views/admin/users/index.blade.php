@extends('layouts.admin')
@section('title', 'Kelola Pengguna - Campus Preloved')

@section('content')
    <div class="page-heading">
        <h1>Manajemen Pengguna</h1>
        <div class="alat">
            <input type="search" data-cari placeholder="Cari di halaman ini...">
            <a href="{{ route('admin.users.create') }}" class="add-button">+ Tambah Pengguna</a>
        </div>
    </div>

    @if (session('success')) <div class="alert-success">{{ session('success') }}</div> @endif
    @if (session('error')) <div class="alert-error">{{ session('error') }}</div> @endif

    <div class="table-container">
        <table class="admin-table">
            <thead><tr><th>Nama</th><th>Email</th><th>WhatsApp</th><th>Role</th><th>Aksi</th></tr></thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->no_whatsapp ?: '-' }}</td>
                        <td>{{ ucfirst($user->role) }}</td>
                        <td class="action-buttons">
                            <a href="{{ route('admin.users.edit', $user) }}" class="edit-button">Edit</a>
                            @if (auth()->id() !== $user->id)
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                      onsubmit="return confirm('Hapus pengguna ini beserta produknya?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="delete-button">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $users->links('components.pagination') }}
@endsection