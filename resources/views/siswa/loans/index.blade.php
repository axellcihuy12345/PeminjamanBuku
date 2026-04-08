@extends('layouts.siswa')

@section('title', 'Buku Saya')

@section('content')

{{-- INFO CARD --}}
<div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-6">

    <div class="bg-white border rounded-xl p-4 shadow-sm">
        <p class="text-sm text-gray-500">Sedang Dipinjam</p>
        <p class="text-2xl font-bold text-yellow-600">
            {{ $loans->where('status','dipinjam')->count() }}
        </p>
    </div>

    <div class="bg-white border rounded-xl p-4 shadow-sm">
        <p class="text-sm text-gray-500">Sudah Dikembalikan</p>
        <p class="text-2xl font-bold text-green-600">
            {{ $loans->where('status','dikembalikan')->count() }}
        </p>
    </div>

    <div class="bg-white border rounded-xl p-4 shadow-sm">
        <p class="text-sm text-gray-500">Menunggu Persetujuan</p>
        <p class="text-2xl font-bold text-blue-600">
            {{ $loans->whereIn('status',['menunggu','menunggu_konfirmasi'])->count() }}
        </p>
    </div>

</div>


<div class="bg-white rounded-2xl shadow-sm border overflow-hidden">

    @if(session('error'))
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    <table class="w-full text-sm">

        <thead class="bg-gray-50 text-gray-700 border-b">
            <tr>
                <th class="px-6 py-4 text-left font-semibold">Buku</th>
                <th class="px-6 py-4 text-left font-semibold">Tanggal Pinjam</th>
                <th class="px-6 py-4 text-left font-semibold">Batas Kembali</th>
                <th class="px-6 py-4 text-left font-semibold">Tanggal Pengembalian</th>
                <th class="px-6 py-4 text-left font-semibold">Status</th>
                <th class="px-6 py-4 text-left font-semibold">Aksi</th>
            </tr>
        </thead>

        <tbody class="divide-y">

            @foreach($loans as $loan)

                <tr class="hover:bg-gray-50 transition">

                    {{-- BUKU --}}
                    <td class="px-6 py-4">

                        <div class="flex gap-4 items-center">

                            <img
                                src="{{ asset('storage/'.$loan->book->gambar) }}"
                                class="w-12 h-16 object-cover rounded shadow-sm"
                            >

                            <div>

                                <p class="font-semibold text-gray-900 leading-tight">
                                    {{ $loan->book->judul }}
                                </p>

                                <p class="text-xs text-gray-500 mt-1">
                                    {{ $loan->book->penulis }}
                                </p>

                                <p class="text-xs text-gray-400">
                                    {{ $loan->book->penerbit }} • {{ $loan->book->tahun_terbit }}
                                </p>

                            </div>

                        </div>

                    </td>


                    {{-- PINJAM --}}
                    <td class="px-6 py-4 text-gray-600">
                        {{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->translatedFormat('d F Y') }}
                    </td>


                    {{-- BATAS --}}
                    <td class="px-6 py-4 text-gray-600">
                        {{ \Carbon\Carbon::parse($loan->tanggal_kembali)->translatedFormat('d F Y') }}
                    </td>


                    {{-- PENGEMBALIAN --}}
                    <td class="px-6 py-4 text-gray-600">

                        @if($loan->tanggal_pengembalian)

                            {{ \Carbon\Carbon::parse($loan->tanggal_pengembalian)->translatedFormat('d F Y') }}

                        @else

                            <span class="text-gray-400 text-xs">Belum dikembalikan</span>

                        @endif

                    </td>


                    {{-- STATUS --}}
                    <td class="px-6 py-4">

                        @if($loan->status == 'menunggu')

                            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-semibold">
                                Menunggu ACC
                            </span>

                        @elseif($loan->status == 'dipinjam')

                            @if(now()->gt($loan->tanggal_kembali))

                                <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-semibold">
                                    Terlambat
                                </span>

                            @else

                                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-semibold">
                                    Dipinjam
                                </span>

                            @endif

                        @elseif($loan->status == 'menunggu_konfirmasi')

                            <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-xs font-semibold whitespace-nowrap">
                                Menunggu Konfirmasi
                            </span>

                        @elseif($loan->status == 'dikembalikan')

                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">
                                Dikembalikan
                            </span>

                        @endif

                    </td>


                    {{-- AKSI --}}
                    <td class="px-6 py-4">

                        @if($loan->status == 'dipinjam')

                            <form action="{{ route('loans.return',$loan->id) }}" method="POST">
                                @csrf
                                @method('PATCH')

                                <button
                                    class="bg-indigo-600 hover:bg-indigo-700 text-xs px-4 py-2 rounded-lg font-semibold shadow-sm transition"
                                >
                                    Kembalikan
                                </button>

                            </form>

                        @else

                            <span class="text-gray-400 text-sm">-</span>

                        @endif

                    </td>

                </tr>

            @endforeach

        </tbody>

    </table>

</div>

@endsection