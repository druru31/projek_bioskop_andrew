@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Admin Dashboard</h2>
    
    <div class="mb-4">
        <a href="{{ route('admin.films.index') }}" class="btn btn-primary">Kelola Film</a>
        <a href="{{ route('admin.studios.index') }}" class="btn btn-secondary">Kelola Studio</a>
        <a href="{{ route('admin.schedules.index') }}" class="btn btn-info text-white">Kelola Jadwal</a>
        <a href="{{ route('admin.export') }}" class="btn btn-success">
            <i class="fas fa-file-csv"></i> Download Laporan (CSV)
        </a>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-header">Total Pendapatan</div>
                <div class="card-body">
                    <h3 class="card-title">Rp {{ number_format($totalEarnings) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-warning mb-3">
                <div class="card-header">Booking Pending</div>
                <div class="card-body">
                    <h3 class="card-title">{{ $pendingBookings }} Transaksi</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
                <div class="card-header">Total Film</div>
                <div class="card-body">
                    <h3 class="card-title">{{ $totalFilms }} Film</h3>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection