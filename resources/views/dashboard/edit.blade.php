@extends('layout')

@section('content')
<h3 class="mb-3">Edit Tugas</h3>

@if($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('todo.update', $todo->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="title" class="form-label">Judul</label>
        <input type="text" id="title" name="title" value="{{ old('title', $todo->title) }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Deskripsi</label>
        <textarea id="description" name="description" class="form-control" rows="4" required>{{ old('description', $todo->description) }}</textarea>
    </div>

    {{-- ===== Tambahan input date ===== --}}
    <div class="mb-3">
        <label for="date" class="form-label">Tanggal</label>
        <input
            type="date"
            id="date"
            name="date"
            class="form-control"
            value="{{ old('date', $todo->date ? \Carbon\Carbon::parse($todo->date)->format('Y-m-d') : '') }}"
            required
        >
    </div>

    <div class="form-check mb-3">
        <input type="checkbox" id="is_done" name="is_done" value="1" class="form-check-input" {{ old('is_done', $todo->is_done) ? 'checked' : '' }}>
        <label for="is_done" class="form-check-label">Tandai selesai</label>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Kembali</a>
    </div>
</form>

@if(session('success'))
    <script>
        alert("{{ session('success') }}");
    </script>
@endif
@endsection
