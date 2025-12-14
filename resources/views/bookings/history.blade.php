@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Riwayat Pemesanan</h3>
    <div class="card shadow-sm mt-3">
        <div class="card-body">
            @if($bookings->isEmpty())
                <p class="text-center text-muted">Belum ada riwayat pemesanan.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
    <tr>
        <th>Tanggal Booking</th>
        <th>Film</th>
        <th>Jadwal</th>
        <th>Kursi</th>
        <th>Total</th>
        <th>Status</th>
        <th>Aksi</th> </tr>
</thead>

<tbody>
    @forelse($bookings as $booking)
    <tr>
        <td>{{ $booking->created_at->format('d M Y') }}</td>
        <td>{{ $booking->schedule->film->title }}</td> <td>
            {{ $booking->schedule->show_time ? $booking->schedule->show_time->format('d M H:i') : '-' }}<br>
    
    <small class="text-muted">
        {{ optional($booking->schedule->studio)->name ?? 'Studio Dihapus' }}
    </small>
</td>
        <td>{{ $booking->seat_number }}</td> <td>Rp {{ number_format($booking->total_price) }}</td>
        
       <td>
    @if($booking->status == 'pending')
        <span class="badge bg-warning text-dark">Menunggu Pembayaran</span>
        
    {{-- Tambahkan 'confirmed' di sini --}}
    @elseif($booking->status == 'success' || $booking->status == 'paid' || $booking->status == 'confirmed')
        <span class="badge bg-success">Berhasil</span>
        
    @else
        <span class="badge bg-danger">Batal</span>
        {{-- Debugging text boleh dihapus sekarang --}}
    @endif
</td>

<td>
    @if($booking->status == 'pending')
        <a href="#" class="btn btn-primary btn-sm">Bayar Sekarang</a>
        
    {{-- Tambahkan 'confirmed' di sini juga agar tombol tiket muncul --}}
    @elseif($booking->status == 'success' || $booking->status == 'paid' || $booking->status == 'confirmed')
        <a href="{{ route('bookings.ticket', $booking->id) }}" class="btn btn-info btn-sm text-white">
            <i class="fas fa-ticket-alt"></i> Lihat Tiket
        </a>
        
    @else
        <span class="text-muted">-</span>
    @endif
</td>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="7" class="text-center">Belum ada riwayat pemesanan.</td>
    </tr>
    @endforelse
</tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection