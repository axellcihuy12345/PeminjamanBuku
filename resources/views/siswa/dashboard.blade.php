@extends('layouts.siswa')

@section('title', 'Dashboard')

@section('content')

<!-- Statistik -->
<div class="grid md:grid-cols-3 gap-6">

    <!-- Buku Dipinjam -->
    <div class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-md transition flex items-center justify-between">

        <div>
            <p class="text-gray-500 text-sm">Buku Aktif Dipinjam</p>

            <h3 class="text-3xl font-bold mt-2 text-yellow-500">
                {{ $totalDipinjam ?? 0 }}
            </h3>
        </div>

        <div class="bg-yellow-100 p-4 rounded-xl">
            📚
        </div>

    </div>


    <!-- Buku Dikembalikan -->
    <div class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-md transition flex items-center justify-between">

        <div>
            <p class="text-gray-500 text-sm">Buku Dikembalikan</p>

            <h3 class="text-3xl font-bold mt-2 text-green-600">
                {{ $totalDikembalikan ?? 0 }}
            </h3>
        </div>

        <div class="bg-green-100 p-4 rounded-xl">
            ✅
        </div>

    </div>


    <!-- Menunggu -->
    <div class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-md transition flex items-center justify-between">

        <div>
            <p class="text-gray-500 text-sm">Menunggu Persetujuan</p>

            <h3 class="text-3xl font-bold mt-2 text-blue-600">
                {{ $totalMenunggu ?? 0 }}
            </h3>
        </div>

        <div class="bg-blue-100 p-4 rounded-xl">
            ⏳
        </div>

    </div>

</div>


<!-- Welcome Card -->
<div class="mt-8 bg-white p-6 rounded-2xl shadow-sm border">

    <h4 class="font-semibold text-lg mb-2">
        Halo, {{ auth()->user()->nama }} 👋
    </h4>

    <p class="text-gray-500 text-sm mb-4">
        Selamat datang di sistem perpustakaan. Kamu bisa meminjam buku,
        melihat riwayat peminjaman, dan mengelola buku yang sedang kamu pinjam.
    </p>

    <a href="/buku"
        class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg text-sm font-semibold transition">
        Lihat Daftar Buku
    </a>

</div>


@endsection