@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-4">
            <img src="{{ $film->poster_image ? asset('storage/'.$film->poster_image) : 'https://via.placeholder.com/300x450' }}" 
                 class="img-fluid rounded shadow" alt="{{ $film->title }}">
        </div>

        <div class="col-md-8">
            <h1 class="fw-bold">{{ $film->title }}</h1>
            <p class="text-muted">{{ $film->genre }} | {{ $film->duration_minutes }} Menit</p>
            <hr>
            <h4>Sinopsis</h4>
            <p>{{ $film->description }}</p>

            <h4 class="mt-5 mb-3">Jadwal Tayang</h4>
            @if($film->schedules->count() > 0)
                <div class="row">
                    @foreach($film->schedules as $schedule)
                    <div class="col-md-4 mb-3">
                        <div class="card text-center border-primary">
                            <div class="card-body">
                                <h5 class="card-title text-primary">
                                    {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }}
                                </h5>
                                <p class="small text-muted mb-1">
                                    {{ \Carbon\Carbon::parse($schedule->start_time)->format('d M Y') }}
                                </p>
                                <p class="card-text fw-bold">{{ $schedule->studio->name }}</p>
                                <p class="text-success">Rp {{ number_format($schedule->price, 0, ',', '.') }}</p>
                                
                                <a href="{{ route('booking.create', $schedule->id) }}" class="btn btn-outline-primary btn-sm w-100">
                                    Pesan Kursi
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="alert alert-warning">Belum ada jadwal tersedia untuk film ini.</div>
            @endif
        </div>
    </div>
</div>
@endsection