@extends('layout')

@section('content')
<h3 class="text-center mb-4">Login</h3>

{{-- Tampilkan pesan sukses dari register --}}
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

{{-- Tampilkan pesan error login --}}
@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('login.post') }}">
    @csrf
    <div class="mb-3">
        <label>Email</label>
        <input type="email" class="form-control" name="email" placeholder="Masukkan email"
            value="{{ old('email') }}">
    </div>

    <div class="mb-3">
        <label>Password</label>
        <input type="password" class="form-control" name="password" placeholder="Masukkan password">
    </div>

    <button type="submit" class="btn btn-primary w-100">Login</button>

    <p class="text-center mt-2">
        Belum punya akun?
        <a href="{{ route('register') }}">Daftar di sini</a>
    </p>
</form>
@endsection
