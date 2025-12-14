<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Booking;

class DashboardController extends Controller
{
    public function index()
    {
        // Hitung data untuk statistik dashboard
        $totalFilms = Film::count();
        $totalEarnings = Booking::where('status', 'paid')->sum('total_price');
        $pendingBookings = Booking::where('status', 'pending')->count();

        return view('admin.dashboard', compact('totalFilms', 'totalEarnings', 'pendingBookings'));
    }

    public function export()
    {
        $fileName = 'laporan-penjualan-' . date('Y-m-d_H-i') . '.csv';

        // Ambil data booking (Status Success/Paid/Confirmed saja biar laporannya valid)
        $bookings = Booking::with(['user', 'schedule.film', 'schedule.studio'])
                    ->whereIn('status', ['success', 'paid', 'confirmed']) // Filter hanya yang sudah bayar
                    ->latest()
                    ->get();

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use ($bookings) {
            $file = fopen('php://output', 'w');

            // 1. Tulis Header Kolom (Judul di baris pertama Excel)
            fputcsv($file, ['No', 'Tanggal Transaksi', 'Nama Customer', 'Film', 'Studio', 'Kursi', 'Total Bayar', 'Status']);

            // 2. Tulis Data Baris demi Baris
            foreach ($bookings as $key => $booking) {
                fputcsv($file, [
                    $key + 1,
                    $booking->created_at->format('d-m-Y H:i'),
                    $booking->user->name ?? 'User Terhapus', // Jaga-jaga user dihapus
                    $booking->schedule->film->title ?? 'Film Dihapus',
                    $booking->schedule->studio->name ?? '-',
                    $booking->seat_number,
                    $booking->total_price,
                    $booking->status
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}