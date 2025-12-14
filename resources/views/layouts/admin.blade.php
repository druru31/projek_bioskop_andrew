<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

    <nav class="bg-gray-900 text-white shadow-lg">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <div class="text-xl font-bold text-yellow-500">
                BIOSKOP ADMIN
            </div>
            
            <div class="flex space-x-6">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-yellow-400 {{ request()->is('admin/dashboard') ? 'text-yellow-400 font-bold' : '' }}">Dashboard</a>
                <a href="{{ route('admin.films.index') }}" class="hover:text-yellow-400 {{ request()->is('admin/films*') ? 'text-yellow-400 font-bold' : '' }}">Kelola Film</a>
                <a href="{{ route('admin.schedules.index') }}" class="hover:text-yellow-400 {{ request()->is('admin/schedules*') ? 'text-yellow-400 font-bold' : '' }}">Kelola Jadwal</a>
            </div>

            <div>
                <span class="mr-4 text-gray-400">Halo, Admin</span>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-600 px-3 py-1 rounded text-sm hover:bg-red-700">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mx-auto p-6">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </div>

</body>
</html>