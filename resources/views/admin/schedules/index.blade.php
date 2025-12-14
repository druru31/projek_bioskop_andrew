@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">Daftar Jadwal Tayang</h2>
    <a href="{{ route('admin.schedules.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">+ Buat Jadwal</a>
</div>

<div class="bg-white shadow rounded-lg overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-gray-200">
            <tr>
                <th class="p-3">Tanggal & Jam</th>
                <th class="p-3">Film</th>
                <th class="p-3">Studio</th>
                <th class="p-3">Harga</th>
            </tr>
        </thead>
        <tbody>
            @foreach($schedules as $schedule)
            <tr class="border-b">
                <td class="p-3">{{ $schedule->start_time }}</td>
                <td class="p-3 font-bold">{{ $schedule->film->title }}</td>
                <td class="p-3">{{ $schedule->studio->name }}</td>
                <td class="p-3">Rp {{ number_format($schedule->price) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection