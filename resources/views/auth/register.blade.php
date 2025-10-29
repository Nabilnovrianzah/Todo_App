@extends('layout')

@section('content')
<h3 class="text-center mb-4">Register</h3>

{{-- Tampilkan error validasi --}}
@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('register.post') }}">
    @csrf
    <div class="mb-3">
        <label>Nama Lengkap</label>
        <input type="text" class="form-control" name="name" placeholder="Masukkan nama lengkap"
            value="{{ old('name') }}">
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" class="form-control" name="email" placeholder="Masukkan email"
            value="{{ old('email') }}">
    </div>

    <div class="mb-3">
        <label>Password</label>
        <input type="password" class="form-control" name="password" placeholder="Masukkan password">
    </div>

    <div class="mb-3">
        <label>Konfirmasi Password</label>
        <input type="password" class="form-control" name="password_confirmation" placeholder="Ulangi password">
    </div>

    <button type="submit" class="btn btn-success w-100">Daftar</button>

    <p class="text-center mt-2">
        Sudah punya akun?
        <a href="{{ route('login') }}">Login</a>
    </p>
</form>
@endsection
