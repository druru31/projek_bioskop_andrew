@extends('layouts.app')

@section('content')
<div class="container text-center">
    <div class="card mx-auto shadow" style="max-width: 500px;">
        <div class="card-body">
            <h1 class="text-success mb-3"><i class="bi bi-check-circle-fill"></i></h1>
            <h3 class="card-title">Pembayaran Berhasil!</h3>
            <p class="text-muted">Terima kasih telah memesan tiket.</p>
            
            <hr class="border-2 border-top border-dashed">
            
            <div class="text-start p-3 bg-light rounded">
                <h5 class="text-center fw-bold">E-TICKET / STRUK</h5>
                <p class="mb-1"><strong>Kode Booking:</strong> #BOOK-{{ $booking->id }}</p>
                <p class="mb-1"><strong>Nama:</strong> {{ $booking->user->name }}</p>
                <p class="mb-1"><strong>Film:</strong> {{ $booking->schedule->film->title }}</p>
                <p class="mb-1"><strong>Jadwal:</strong> {{ $booking->schedule->start_time }}</p>
                <p class="mb-1"><strong>Studio:</strong> {{ $booking->schedule->studio->name }}</p>
                <p class="mb-1"><strong>Kursi:</strong> {{ $booking->seat_number }}</p>
                <p class="mb-0 text-success fw-bold">STATUS: LUNAS</p>
            </div>

            <div class="mt-4">
                <a href="{{ route('booking.history') }}" class="btn btn-secondary">Lihat History</a>
                <a href="/" class="btn btn-primary">Kembali ke Home</a>
            </div>
        </div>
    </div>
</div>
@endsection