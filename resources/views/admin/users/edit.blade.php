@extends('layouts.admin')

@section('title', 'Edit Pengguna - Campus Preloved')

@section('content')
    <div class="form-container">
        <h1>Edit Pengguna</h1>
        <form action="{{ route('admin.users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.users._form')
        </form>
    </div>
@endsection