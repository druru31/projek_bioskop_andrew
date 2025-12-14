<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    // 1. TAMPILKAN HALAMAN PILIH KURSI
    public function showSeatSelection($scheduleId)
    {
        // Ambil data jadwal beserta film dan studionya
        $schedule = Schedule::with(['film', 'studio'])->findOrFail($scheduleId);

        // Cek kursi mana saja yang SUDAH terbooking di jadwal ini
        $bookedSeats = Booking::where('schedule_id', $scheduleId)
                        ->pluck('seat_number') // Ambil nomor kursinya saja
                        ->toArray();

        // Oper data ke View
        return view('bookings.seat_selection', compact('schedule', 'bookedSeats'));
    }

    // 2. PROSES SIMPAN PEMESANAN (BOOKING)
    public function storeSeat(Request $request)
    {
        // Validasi input
        $request->validate([
            'schedule_id' => 'required|exists:schedules,id',
            'seat_number' => 'required|string', // Contoh input: "A3"
        ]);

        // Cek lagi apakah kursi sudah diambil orang lain di detik-detik terakhir
        $exists = Booking::where('schedule_id', $request->schedule_id)
                         ->where('seat_number', $request->seat_number)
                         ->exists();

        if ($exists) {
            return back()->with('error', 'Maaf, kursi tersebut baru saja dipesan orang lain!');
        }

        // Simpan ke Database
        $booking = Booking::create([
            'user_id'     => Auth::id(), // Pastikan user sudah login
            'schedule_id' => $request->schedule_id,
            'seat_number' => $request->seat_number,
            'status'      => 'confirmed', // Atau 'pending' jika ada payment gateway
            'total_price' => Schedule::find($request->schedule_id)->price,
        ]);

        // Redirect ke halaman sukses atau riwayat
        return redirect()->route('bookings.history')->with('success', 'Tiket berhasil dipesan!');
    }
    
    // 3. HALAMAN RIWAYAT BOOKING (Opsional/Tambahan)
    public function history()
{
    // Mengambil data booking milik user yang login
    // Diurutkan dari yang terbaru (latest)
    $bookings = \App\Models\Booking::where('user_id', auth()->id())
                    ->with(['schedule.film', 'schedule.studio']) // Eager load relasi biar ringan
                    ->latest()
                    ->get();

    return view('bookings.history', compact('bookings'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Karena alur booking kita dimulai dari pilih Film -> Jadwal -> Kursi,
        // Kita alihkan user ke halaman utama saja jika mereka nyasar ke sini.
        return redirect('/');
        
        // ATAU, jika kamu mau menampilkan form manual, bisa return view:
        // return view('bookings.create'); 
    }
    // Menampilkan Detail Tiket (Struk)
    public function showTicket($id)
{
    // 1. Cari data booking
    $booking = \App\Models\Booking::findOrFail($id); // Gunakan findOrFail agar 404 jika tidak ada

    // 2. SECURITY CHECK (Anti IDOR)
    // Cek apakah user yang login ADALAH pemilik booking ini?
    if ($booking->user_id !== auth()->id()) {
        // Jika bukan miliknya, tendang keluar (403 Forbidden)
        abort(403, 'Anda tidak berhak melihat tiket ini.');
    }

    // 3. Jika lolos, tampilkan view
    return view('bookings.ticket', compact('booking'));
}
}