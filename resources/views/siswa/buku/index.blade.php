@extends('layouts.siswa')

@section('title', 'Daftar Buku')

@if(session('success'))
    <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg mb-4">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="bg-red-100 text-red-700 px-4 py-3 rounded-lg mb-4">
        {{ session('error') }}
    </div>
@endif

@section('content')

<div class="mb-4 flex gap-3 items-center">

    <form method="GET" class="flex gap-2">

        {{-- SEARCH --}}
        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari judul buku..."
            class="border rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
        >

        {{-- FILTER KATEGORI --}}
        <select
            name="category"
            class="border rounded-lg px-3 py-2 text-sm"
        >
            <option value="">Semua Kategori</option>

            @foreach($categories as $category)
                <option
                    value="{{ $category->id }}"
                    {{ request('category') == $category->id ? 'selected' : '' }}
                >
                    {{ $category->nama_kategori }}
                </option>
            @endforeach

        </select>

        <button
            type="submit"
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold"
        >
            Cari
        </button>

    </form>

</div>


<!-- TABLE -->
<div class="bg-white rounded-2xl shadow-sm border overflow-hidden">

    <table class="w-full text-sm">

        <thead class="bg-gray-50 border-b text-gray-700">
            <tr>
                <th class="px-6 py-4 text-left font-semibold">Buku</th>
                <th class="px-6 py-4 text-left font-semibold">Kategori</th>
                <th class="px-6 py-4 text-left font-semibold">Stok</th>
                <th class="px-6 py-4 text-left font-semibold">Aksi</th>
            </tr>
        </thead>

        <tbody class="divide-y">

            @foreach ($books as $book)

                <tr class="hover:bg-gray-50 transition">

                    <!-- BUKU -->
                    <td class="px-6 py-4">

                        <div class="flex gap-4 items-center">

                            @if($book->gambar)

                                <img
                                    src="{{ asset('storage/'.$book->gambar) }}"
                                    class="w-14 h-20 object-cover rounded shadow-sm"
                                >

                            @else

                                <div class="w-14 h-20 bg-gray-100 flex items-center justify-center text-xs text-gray-400 rounded">
                                    No Image
                                </div>

                            @endif


                            <div>

                                <p class="font-semibold text-gray-900 leading-tight">
                                    {{ $book->judul }}
                                </p>

                                <p class="text-gray-500 text-xs mt-1">
                                    {{ $book->penulis }}
                                </p>

                                <p class="text-gray-400 text-xs">
                                    {{ $book->penerbit }} • {{ $book->tahun_terbit }}
                                </p>

                            </div>

                        </div>

                    </td>


                    <!-- KATEGORI -->
                    <td class="px-6 py-4 text-gray-700">

                        <span class="bg-indigo-100 text-indigo-700 text-xs px-3 py-1 rounded-full font-medium">
                            {{ $book->category->nama_kategori ?? '-' }}
                        </span>

                    </td>


                    <!-- STOK -->
                    <td class="px-6 py-4">

                        @if($book->stok > 0)

                            <span class="text-green-600 font-semibold">
                                {{ $book->stok }} tersedia
                            </span>

                        @else

                            <span class="text-red-500 font-semibold">
                                Stok habis
                            </span>

                        @endif

                    </td>


                    <!-- AKSI -->
                    <td class="px-6 py-4">

                        @if($book->stok > 0)

                            <form action="{{ route('loans.store', $book->id) }}" method="POST">
                                @csrf

                                <button
                                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-xs font-semibold rounded-lg shadow transition"
                                >
                                    Pinjam Buku
                                </button>

                            </form>

                        @else

                            <button
                                disabled
                                class="px-4 py-2 bg-gray-200 text-gray-500 text-xs font-semibold rounded-lg cursor-not-allowed"
                            >
                                Tidak tersedia
                            </button>

                        @endif

                    </td>

                </tr>

            @endforeach

        </tbody>

    </table>

</div>

@endsection