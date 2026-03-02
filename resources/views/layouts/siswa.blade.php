<!DOCTYPE html>
<html>
<head>
    <title>@yield('title') - Perpustakaan</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50">

<div class="flex h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-white border-r flex flex-col">

        <div class="p-6 text-xl font-bold border-b">
             Perpustakaan
        </div>

        <nav class="p-4 space-y-1 flex-1">

            <a href="{{ route('member.dashboard') }}"
               class="block px-4 py-2 rounded-xl transition
               {{ request()->routeIs('member.dashboard') ? 'bg-blue-100 text-blue-700 font-semibold' : 'hover:bg-gray-100' }}">
                Dashboard
            </a>

            <a href="{{ route('siswa.buku') }}"
               class="block px-4 py-2 rounded-xl transition
               {{ request()->routeIs('siswa.buku') ? 'bg-blue-100 text-blue-700 font-semibold' : 'hover:bg-gray-100' }}">
                Daftar Buku
            </a>

            <a href="{{ route('loans.index') }}"
               class="block px-4 py-2 rounded-xl transition
               {{ request()->routeIs('loans.index') ? 'bg-blue-100 text-blue-700 font-semibold' : 'hover:bg-gray-100' }}">
                Buku Saya
            </a>

        </nav>

        <!-- Logout bawah -->
        <div class="p-4 border-t">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full bg-red-500 hover:bg-red-600 text-white py-2 rounded-xl transition text-sm">
                    Logout
                </button>
            </form>
        </div>

    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col">

        <!-- Topbar -->
        <header class="bg-white border-b px-6 py-4 flex justify-between items-center">
            <h1 class="text-lg font-semibold">
                @yield('title', 'Dashboard')
            </h1>

            <span class="text-gray-600 text-sm">
                 {{ auth()->user()->username }}
            </span>
        </header>

        <!-- Content -->
        <main class="flex-1 p-8 overflow-y-auto">
            @yield('content')
        </main>

    </div>

</div>

</body>
</html>