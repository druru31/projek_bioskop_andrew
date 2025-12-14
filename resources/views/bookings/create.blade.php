@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white text-center">
                    <h4>Pilih Kursi</h4>
                    <small>{{ $schedule->studio->name }}</small>
                </div>
                <div class="card-body">
                    <div class="screen mb-5 text-center bg-secondary text-white py-1 mx-auto" style="width: 80%; border-radius: 0 0 50px 50px;">
                        LAYAR BIOSKOP
                    </div>

                    <form action="{{ route('booking.store') }}" method="POST" id="bookingForm">
                        @csrf
                        <input type="hidden" name="schedule_id" value="{{ $schedule->id }}">
                        
                        <div class="d-flex flex-column align-items-center">
                            @foreach($rows as $row)
                                <div class="d-flex justify-content-center mb-2">
                                    @for($i = 1; $i <= $cols; $i++)
                                        @php 
                                            $seatName = $row . $i; 
                                            $isTaken = in_array($seatName, $bookedSeats);
                                        @endphp
                                        
                                        <div class="mx-1">
                                            <input type="checkbox" 
                                                   class="btn-check seat-checkbox" 
                                                   name="seats[]" 
                                                   id="seat-{{ $seatName }}" 
                                                   value="{{ $seatName }}" 
                                                   {{ $isTaken ? 'disabled' : '' }}
                                                   autocomplete="off">
                                            
                                            <label class="btn btn-outline-{{ $isTaken ? 'danger' : 'primary' }} btn-sm" 
                                                   for="seat-{{ $seatName }}" 
                                                   style="width: 40px;">
                                                {{ $seatName }}
                                            </label>
                                        </div>
                                    @endfor
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-4 text-center">
                            <span class="badge bg-primary">Tersedia</span>
                            <span class="badge bg-success">Dipilih</span>
                            <span class="badge bg-danger">Terisi</span>
                        </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm">
                <img src="{{ asset('storage/' . $schedule->film->poster_image) }}" class="card-img-top" alt="Poster" style="height: 200px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title">{{ $schedule->film->title }}</h5>
                    <p class="mb-1"><i class="fa fa-calendar"></i> {{ \Carbon\Carbon::parse($schedule->start_time)->format('d M Y, H:i') }}</p>
                    <p class="mb-3"><i class="fa fa-money"></i> Rp {{ number_format($schedule->price, 0, ',', '.') }} / tiket</p>
                    
                    <hr>
                    <h6>Kursi Dipilih: <span id="selected-seats-display" class="text-primary">-</span></h6>
                    <h4>Total: Rp <span id="total-price-display">0</span></h4>
                    
                    <button type="submit" class="btn btn-success w-100 mt-3" id="btn-submit" disabled>
                        Lanjut Pembayaran
                    </button>
                    </form> </div>
            </div>
        </div>
    </div>
</div>

<script>
    const pricePerTicket = {{ $schedule->price }};
    const checkboxes = document.querySelectorAll('.seat-checkbox');
    const displaySeats = document.getElementById('selected-seats-display');
    const displayPrice = document.getElementById('total-price-display');
    const btnSubmit = document.getElementById('btn-submit');

    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            let selected = [];
            checkboxes.forEach(box => {
                if(box.checked) selected.push(box.value);
            });

            if(selected.length > 0) {
                displaySeats.innerText = selected.join(', ');
                displayPrice.innerText = new Intl.NumberFormat('id-ID').format(selected.length * pricePerTicket);
                btnSubmit.disabled = false;
            } else {
                displaySeats.innerText = '-';
                displayPrice.innerText = '0';
                btnSubmit.disabled = true;
            }
        });
    });
</script>
@endsection