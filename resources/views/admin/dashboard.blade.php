@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')

<h2 class="text-2xl font-bold mb-6">Dashboard Admin</h2>

<div class="grid md:grid-cols-4 gap-6">

    <div class="bg-white p-6 rounded-2xl border hover:shadow-md transition">
        <p class="text-gray-500 text-sm">Total Buku</p>
        <h3 class="text-3xl font-bold mt-2 text-blue-600">
            {{ $totalBuku ?? 0 }}
        </h3>
    </div>

    <div class="bg-white p-6 rounded-2xl border hover:shadow-md transition">
        <p class="text-gray-500 text-sm">Total Anggota</p>
        <h3 class="text-3xl font-bold mt-2 text-green-600">
            {{ $totalAnggota ?? 0 }}
        </h3>
    </div>

    <div class="bg-white p-6 rounded-2xl border hover:shadow-md transition">
        <p class="text-gray-500 text-sm">Total Peminjaman</p>
        <h3 class="text-3xl font-bold mt-2 text-yellow-600">
            {{ $totalPeminjaman ?? 0 }}
        </h3>
    </div>

    <div class="bg-white p-6 rounded-2xl border hover:shadow-md transition">
        <p class="text-gray-500 text-sm">Menunggu ACC</p>
        <h3 class="text-3xl font-bold mt-2 text-red-600">
            {{ $totalMenunggu ?? 0 }}
        </h3>
    </div>

</div>

<div class="mt-8 bg-white p-6 rounded-2xl border">
    <h4 class="font-semibold text-lg mb-2">
        Selamat Datang, {{ auth()->user()->username }} 👋
    </h4>
    <p class="text-gray-500 text-sm">
        Sistem Manajemen Perpustakaan berbasis Laravel.
    </p>
</div>

@endsection