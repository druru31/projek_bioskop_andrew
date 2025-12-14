@extends('layouts.app')

@section('content')
<div class="container mt-5 text-center">
    <div class="card mx-auto shadow" style="max-width: 500px; border-top: 5px solid green;">
        <div class="card-body">
            <div class="mb-4">
                <i class="fa fa-check-circle text-success" style="font-size: 60px;"></i>
                <h3 class="mt-3">Pembayaran Berhasil!</h3>
                <p class="text-muted">Kode Booking: #{{ $booking->id }}</p>
            </div>

            <div class="ticket-details text-start bg-light p-3 rounded">
                <h5 class="fw-bold">{{ $booking->schedule->film->title }}</h5>
                <p class="mb-1">Studio: {{ $booking->schedule->studio->name }}</p>
                <p class="mb-1">Waktu: {{ \Carbon\Carbon::parse($booking->schedule->start_time)->format('d M Y, H:i') }}</p>
                <p class="mb-1">Kursi: <strong>{{ $booking->seat_numbers }}</strong></p>
                <hr>
                <div class="d-flex justify-content-between">
                    <span>Status</span>
                    <span class="badge bg-success">LUNAS</span>
                </div>
                <div class="d-flex justify-content-between mt-2">
                    <span>Total</span>
                    <span class="fw-bold">Rp {{ number_format($booking->total_price) }}</span>
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('home') }}" class="btn btn-outline-primary">Kembali ke Home</a>
                <button onclick="window.print()" class="btn btn-dark">Cetak Struk</button>
            </div>
        </div>
    </div>
</div>
@endsection