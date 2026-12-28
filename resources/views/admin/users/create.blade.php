@extends('layouts.admin')

@section('title', 'Tambah Pengguna - Campus Preloved')

@section('content')
    <div class="form-container">
        <h1>Tambah Pengguna</h1>
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            @include('admin.users._form')
        </form>
    </div>
@endsection