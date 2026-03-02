@extends('layouts.siswa')

@section('title', 'Daftar Buku')

@section('content')

<h2 class="text-2xl font-bold mb-6">Daftar Buku</h2>

@if(session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded mb-6">
        {{ session('success') }}
    </div>
@endif

<div class="grid grid-cols-2 md:grid-cols-4 gap-6">

@foreach ($books as $book)
    <div class="bg-white rounded-xl border hover:shadow-md transition p-4">

        <!-- Gambar -->
        <div class="flex justify-center mb-3">
            @if($book->gambar)
                <img src="{{ asset('storage/'.$book->gambar) }}"
                     class="h-24 w-20 object-cover rounded">
            @else
                <div class="h-24 w-20 bg-gray-100 flex items-center justify-center text-xs text-gray-400 rounded">
                    No Image
                </div>
            @endif
        </div>

        <!-- Judul -->
        <h3 class="text-sm font-semibold text-center line-clamp-2">
            {{ $book->judul }}
        </h3>

        <!-- Info -->
        <p class="text-xs text-gray-500 text-center mt-1">
            {{ $book->penulis }}
        </p>

        <div class="text-center mt-2 text-xs">
            Stok:
            <span class="font-semibold {{ $book->stok > 0 ? 'text-green-600' : 'text-red-600' }}">
                {{ $book->stok }}
            </span>
        </div>

        <!-- Tombol -->
        <div class="mt-4">
            @if($book->stok > 0)
                <form action="{{ route('loans.store', $book->id) }}" method="POST">
                    @csrf
                    <button class="w-full bg-blue-600 hover:bg-blue-700 text-white text-sm py-2 rounded-lg transition">
                        Pinjam
                    </button>
                </form>
            @else
                <button disabled
                    class="w-full bg-gray-300 text-gray-500 text-sm py-2 rounded-lg">
                    Stok Habis
                </button>
            @endif
        </div>

    </div>
@endforeach

</div>

@endsection