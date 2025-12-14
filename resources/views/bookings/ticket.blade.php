<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Ticket Bioskop</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-800 flex items-center justify-center min-h-screen p-4">

    <div class="bg-white rounded-xl shadow-2xl max-w-sm w-full overflow-hidden relative">
        <div class="bg-blue-600 p-4 text-white text-center">
            <h1 class="text-xl font-bold tracking-wider">TIKET BIOSKOP</h1>
            <p class="text-xs opacity-75">Booking ID: #{{ $booking->id }}</p>
        </div>

        <div class="p-6">
            <div class="text-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800 mb-1">{{ $booking->schedule->film->title }}</h2>
                <p class="text-sm text-gray-500">{{ $booking->schedule->studio->name }}</p>
            </div>

            <div class="flex justify-between border-b border-dashed border-gray-300 pb-4 mb-4">
                <div>
                    <span class="block text-xs text-gray-400 uppercase">Tanggal</span>
                    <span class="font-bold text-gray-800">{{ \Carbon\Carbon::parse($booking->schedule->start_time)->format('d M Y') }}</span>
                </div>
                <div class="text-right">
                    <span class="block text-xs text-gray-400 uppercase">Jam</span>
                    <span class="font-bold text-gray-800">{{ \Carbon\Carbon::parse($booking->schedule->start_time)->format('H:i') }}</span>
                </div>
            </div>

            <div class="flex justify-between items-center">
                <div>
                    <span class="block text-xs text-gray-400 uppercase">Nomor Kursi</span>
                    <span class="text-3xl font-extrabold text-blue-600">{{ $booking->seat_number }}</span>
                </div>
                <div class="text-right">
                    <span class="block text-xs text-gray-400 uppercase">Harga</span>
                    <span class="font-bold text-green-600">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <div class="bg-gray-100 p-4 text-center border-t border-dashed border-gray-300">
            <p class="text-xs text-gray-500 mb-3">Tunjukkan tiket ini kepada petugas pintu masuk.</p>
            <a href="{{ route('bookings.history') }}" class="inline-block bg-gray-800 text-white px-4 py-2 rounded text-sm hover:bg-black transition">
                Kembali ke Riwayat
            </a>
        </div>
        
        <div class="absolute top-[135px] -left-3 w-6 h-6 bg-gray-800 rounded-full"></div>
        <div class="absolute top-[135px] -right-3 w-6 h-6 bg-gray-800 rounded-full"></div>
    </div>

</body>
</html>