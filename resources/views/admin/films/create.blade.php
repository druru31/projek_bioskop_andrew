@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Tambah Film Baru</h3>
    <form action="{{ route('admin.films.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Judul Film</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Genre</label>
            <input type="text" name="genre" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Durasi (Menit)</label>
            <input type="number" name="duration_minutes" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi/Sinopsis</label>
            <textarea name="description" class="form-control" rows="3" required></textarea>
        </div>
        <div class="mb-3">
            <label>Poster Gambar</label>
            <input type="file" name="poster_image" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Simpan Film</button>
    </form>
</div>
@endsection