@extends('layouts.siswa')

@section('title', 'Dashboard')

@section('content')

<h2 class="text-2xl font-bold mb-6">Dashboard</h2>

<div class="grid md:grid-cols-3 gap-6">

    <div class="bg-white p-6 rounded-2xl border hover:shadow-md transition">
        <p class="text-gray-500 text-sm">Buku Aktif Dipinjam</p>
        <h3 class="text-3xl font-bold mt-2 text-yellow-600">
            {{ $totalDipinjam ?? 0 }}
        </h3>
    </div>

    <div class="bg-white p-6 rounded-2xl border hover:shadow-md transition">
        <p class="text-gray-500 text-sm">Buku Dikembalikan</p>
        <h3 class="text-3xl font-bold mt-2 text-green-600">
            {{ $totalDikembalikan ?? 0 }}
        </h3>
    </div>

    <div class="bg-white p-6 rounded-2xl border hover:shadow-md transition">
        <p class="text-gray-500 text-sm">Menunggu Persetujuan</p>
        <h3 class="text-3xl font-bold mt-2 text-blue-600">
            {{ $totalMenunggu ?? 0 }}
        </h3>
    </div>

</div>

<div class="mt-8 bg-white p-6 rounded-2xl border">
    <h4 class="font-semibold text-lg mb-2">
        Halo, {{ auth()->user()->username }} 
    </h4>
    <p class="text-gray-500 text-sm">
        Kelola peminjaman buku kamu dengan mudah melalui sistem perpustakaan ini.
    </p>
</div>

@endsection