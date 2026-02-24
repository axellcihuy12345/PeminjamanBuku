<!DOCTYPE html>
<html>
<head>
    <title>Siswa Panel</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

    <nav class="bg-white shadow p-4 flex justify-between items-center">
    
    <span class="font-bold">Dashboard Siswa</span>

    <div class="flex items-center gap-4">
        <span>{{ auth()->user()->username }}</span>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded">
                Logout
            </button>
        </form>
    </div>

</nav>

    <div class="p-6">
        @yield('content')
    </div>

</body>
</html>