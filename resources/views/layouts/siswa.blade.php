<!DOCTYPE html>
<html>
<head>
    <title>@yield('title') - Perpustakaan</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

<!-- SIDEBAR -->
<aside class="fixed left-0 top-0 w-64 h-screen bg-indigo-700 text-white flex flex-col z-20">

    <div class="p-6 text-xl font-bold border-b border-indigo-600">
        📚 Perpustakaan
    </div>

    <nav class="p-4 space-y-2 text-sm flex-1">

        <a href="{{ route('member.dashboard') }}"
        class="block px-4 py-2 rounded-lg transition
        {{ request()->routeIs('member.dashboard') ? 'bg-white text-indigo-700 font-semibold' : 'hover:bg-indigo-600' }}">
        🏠 Dashboard
        </a>

        <a href="{{ route('siswa.buku') }}"
        class="block px-4 py-2 rounded-lg transition
        {{ request()->routeIs('siswa.buku') ? 'bg-white text-indigo-700 font-semibold' : 'hover:bg-indigo-600' }}">
        📖 Daftar Buku
        </a>

        <a href="{{ route('loans.index') }}"
        class="block px-4 py-2 rounded-lg transition
        {{ request()->routeIs('loans.index') ? 'bg-white text-indigo-700 font-semibold' : 'hover:bg-indigo-600' }}">
        📚 Buku Saya
        </a>

    </nav>

    <div class="p-4 border-t border-indigo-600">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="w-full bg-red-500 hover:bg-red-600 py-2 rounded-lg text-sm transition">
                Logout
            </button>
        </form>
    </div>

</aside>


<!-- NAVBAR -->
<header class="fixed left-64 top-0 right-0 h-16 bg-white border-b flex justify-between items-center px-6 shadow-sm z-10">

    <h1 class="text-lg font-semibold text-gray-700">
        @yield('title', 'Dashboard')
    </h1>

    <div class="flex items-center gap-3">

        <div class="text-right">
            <p class="text-sm font-semibold text-gray-700">
                {{ auth()->user()->username }}
            </p>
            <p class="text-xs text-gray-500">
                {{ auth()->user()->nama }}
            </p>
        </div>

        <div class="w-9 h-9 bg-indigo-500 text-white flex items-center justify-center rounded-full text-sm font-bold">
            {{ strtoupper(substr(auth()->user()->username,0,1)) }}
        </div>

    </div>

</header>


<!-- CONTENT -->
<main class="ml-64 mt-16 p-8 min-h-screen overflow-y-auto">

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="mb-6 bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    @yield('content')

</main>

</body>
</html>