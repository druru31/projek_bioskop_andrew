@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-4">
            <img src="{{ $film->poster }}" class="w-100 rounded shadow" alt="">
        </div>
        <div class="col-md-8">
            <h2>{{ $film->title }}</h2>
            <p class="text-muted">{{ $film->genre }} | {{ $film->duration }} Menit</p>
            <p>{{ $film->description }}</p>
            
            <hr>
            <h4>Jadwal Tayang</h4>
            <div class="row">
                @forelse($film->schedules as $schedule)
                <div class="col-md-4 mb-3">
                    <div class="card border-primary">
                        <div class="card-body text-center">
                            <h5 class="card-title">{{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} WIB</h5>
                            <p class="card-text mb-1">{{ $schedule->studio->name }}</p>
                            <p class="fw-bold text-primary">Rp {{ number_format($schedule->price) }}</p>
                            
                            {{-- Button ini akan memaksa Login jika belum login (middleware) --}}
                            <a href="{{ route('booking.seat', $schedule->id) }}" class="btn btn-outline-primary btn-sm w-100">
                                Pesan Tiket
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                    <p class="text-danger">Belum ada jadwal tayang.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection