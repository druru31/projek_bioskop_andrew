@extends('layouts.app')

@section('content')
<div class="container">
    <div class="text-center mb-5">
        <h1 class="fw-bold">Bioskop XXI</h1>
        <p>Booking tiket nonton jadi lebih mudah</p>
    </div>

    <div class="row">
        @foreach($films as $film)
        <div class="col-md-3 mb-4">
            <div class="card h-100 shadow-sm">
                <img src="{{ $film->poster }}" class="card-img-top" alt="{{ $film->title }}" style="height: 300px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title">{{ $film->title }}</h5>
                    <p class="text-muted small">{{ $film->genre }}</p>
                    <a href="{{ route('film.show', $film->id) }}" class="btn btn-primary w-100 mt-2">Lihat Jadwal</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection