@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Buat Jadwal Tayang</h3>
    <form action="{{ route('admin.schedules.store') }}" method="POST">
        @csrf
        
        <div class="mb-3">
            <label>Pilih Film</label>
            <select name="film_id" class="form-control">
                @foreach($films as $film)
                    <option value="{{ $film->id }}">{{ $film->title }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Pilih Studio</label>
            <select name="studio_id" class="form-control">
                @foreach($studios as $studio)
                    <option value="{{ $studio->id }}">{{ $studio->name }} (Kapasitas: {{ $studio->capacity }})</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Waktu Tayang</label>
            <input type="datetime-local" name="start_time" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Harga Tiket (Rp)</label>
            <input type="number" name="price" class="form-control" placeholder="Contoh: 50000" required>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Jadwal</button>
    </form>
</div>
@endsection