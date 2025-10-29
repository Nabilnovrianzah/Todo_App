@extends('layout')

@section('content')
<h3 class="text-center mb-4 text-success">
    <i class="bi bi-plus-circle"></i> Tambah Tugas Baru
</h3>

<form method="POST" action="{{ route('store') }}">
    @csrf
    <div class="mb-3">
        <label>Judul</label>
        <input type="text" class="form-control" name="title" placeholder="Masukkan judul tugas" required>
    </div>

    <div class="mb-3">
        <label>Deskripsi</label>
        <textarea class="form-control" name="description" rows="3" placeholder="Masukkan deskripsi tugas" required></textarea>
    </div>

    {{-- 🗓️ Tambahkan input tanggal --}}
    <div class="mb-3">
        <label for="date" class="form-label">Tanggal</label>
        <input type="date" name="date" id="date" class="form-control" required>
</div>


    <div class="d-flex justify-content-between">
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <button type="submit" class="btn btn-success">
            <i class="bi bi-check-circle"></i> Simpan
        </button>
    </div>
</form>
@endsection
