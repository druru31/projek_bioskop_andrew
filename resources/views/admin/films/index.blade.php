@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">Daftar Film</h2>
    <a href="{{ route('admin.films.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">+ Tambah Film</a>
</div>

<div class="bg-white shadow rounded-lg overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-gray-200">
            <tr>
                <th class="p-3">Judul</th>
                <th class="p-3">Durasi</th>
                <th class="p-3">Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($films as $film)
            <tr class="border-b">
                <td class="p-3 font-bold">{{ $film->title }}</td>
                <td class="p-3">{{ $film->duration }} Menit</td>
                <td class="p-3 text-sm text-gray-600 truncate max-w-xs">{{ $film->description }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection