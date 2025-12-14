@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="text-center mb-4">Pilih Kursi - {{ $schedule->film->title }}</h3>
    <div class="alert alert-info text-center">
        Studio: {{ $schedule->studio->name }} | Jam: {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }}
    </div>

    {{-- Layar Bioskop --}}
    <div class="w-100 bg-secondary text-white text-center py-2 mb-4 rounded">LAYAR BIOSKOP</div>

    <form action="{{ route('booking.storeSeat') }}" method="POST">
        @csrf
        <input type="hidden" name="schedule_id" value="{{ $schedule->id }}">
        
        <div class="row justify-content-center">
            <div class="col-md-8 text-center">
                <div class="row row-cols-5 g-2"> 
                    {{-- Loop Kursi sesuai Kapasitas Studio --}}
                    @for($i = 1; $i <= $schedule->studio->capacity; $i++)
                        @php
                            $isBooked = in_array($i, $bookedSeats);
                        @endphp
                        <div class="col">
                            <input type="radio" class="btn-check" name="seat_number" id="seat{{$i}}" value="{{$i}}" {{ $isBooked ? 'disabled' : '' }} required>
                            <label class="btn {{ $isBooked ? 'btn-danger' : 'btn-outline-success' }} w-100" for="seat{{$i}}">
                                {{ $i }}
                            </label>
                        </div>
                    @endfor
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <div class="mb-2">
                <span class="badge bg-success">Tersedia</span>
                <span class="badge bg-danger">Terisi</span>
                <span class="badge bg-primary">Pilihanmu</span>
            </div>
            <button type="submit" class="btn btn-primary btn-lg mt-3">Lanjut ke Pembayaran</button>
        </div>
    </form>
</div>
@endsection