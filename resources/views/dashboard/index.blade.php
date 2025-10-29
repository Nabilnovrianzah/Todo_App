@extends('layout')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold text-primary"><i class="bi bi-list-check"></i> Daftar Tugas</h4>
    <a href="{{ route('create') }}" class="btn btn-success shadow-sm">
        <i class="bi bi-plus-circle"></i> Tambah Tugas
    </a>
</div>

@if($todos->isEmpty())
    <div class="alert alert-info text-center">
        <i class="bi bi-emoji-neutral"></i> Belum ada tugas nih. Yuk tambah dulu!
    </div>
@else
    <div class="list-group shadow-sm">
        @foreach($todos as $todo)
            <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                <div>
                    <h6 class="mb-1 {{ $todo->is_done ? 'text-decoration-line-through text-success' : '' }}">
                        {{ $todo->title }}
                    </h6>
                    <small class="text-muted">{{ $todo->description }}</small>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <form action="{{ route('update', $todo->id) }}" method="POST" class="m-0">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="is_done" value="{{ $todo->is_done ? 0 : 1 }}">
                        <button class="btn btn-outline-{{ $todo->is_done ? 'secondary' : 'success' }} btn-sm">
                            <i class="bi bi-check-lg"></i>
                        </button>
                    </form>

                    <a href="{{ route('edit', $todo->id) }}" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-pencil"></i>
                    </a>

                    <form action="{{ route('delete', $todo->id) }}" method="POST" onsubmit="return confirm('Yakin ingin hapus tugas ini?')" class="m-0">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endif

<div class="text-center mt-4">
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-outline-dark">
            <i class="bi bi-box-arrow-right"></i> Logout
        </button>
    </form>
</div>
@endsection
