@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Konfirmasi Pembayaran</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td>Film</td>
                            <th>{{ $booking->schedule->film->title }}</th>
                        </tr>
                        <tr>
                            <td>Jadwal</td>
                            <th>{{ $booking->schedule->start_time }}</th>
                        </tr>
                        <tr>
                            <td>Kursi</td>
                            <th>{{ $booking->seat_numbers }}</th>
                        </tr>
                        <tr class="table-active">
                            <td><strong>Total Bayar</strong></td>
                            <th><h4 class="text-primary">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</h4></th>
                        </tr>
                    </table>

                    <hr>

                    <form action="{{ route('booking.pay', $booking->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Metode Pembayaran (Dummy)</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" value="Transfer Bank" checked>
                                <label class="form-check-label">Transfer Bank (BCA/Mandiri)</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" value="E-Wallet">
                                <label class="form-check-label">E-Wallet (GoPay/OVO)</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" value="Qris">
                                <label class="form-check-label">QRIS</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success w-100 btn-lg">Bayar Sekarang</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection