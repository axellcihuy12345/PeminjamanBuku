@extends('layouts.siswa')

@section('title', 'Buku Saya')

@section('content')

<h2 class="text-2xl font-bold mb-6">Buku Saya</h2>

<div class="bg-white rounded-2xl shadow overflow-hidden">
<table class="w-full text-sm">
    <thead class="bg-gray-100">
        <tr>
            <th class="p-4 text-left">Judul</th>
            <th class="p-4 text-left">Pinjam</th>
            <th class="p-4 text-left">Batas</th>
            <th class="p-4 text-left">Status</th>
            <th class="p-4 text-left">Aksi</th>
        </tr>
    </thead>
    <tbody>

@foreach($loans as $loan)
<tr class="border-t hover:bg-gray-50">

    <td class="p-4 font-medium">
        {{ $loan->book->judul }}
    </td>

    <td class="p-4">
        {{ $loan->tanggal_pinjam }}
    </td>

    <td class="p-4">
        {{ $loan->tanggal_kembali }}
    </td>

    {{-- STATUS BADGE --}}
    <td class="p-4">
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
            <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-xs font-semibold">
                Menunggu Konfirmasi
            </span>

        @elseif($loan->status == 'dikembalikan')
            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">
                Dikembalikan
            </span>
        @endif
    </td>

    {{-- AKSI --}}
    <td class="p-4">
        @if($loan->status == 'dipinjam')
            <form action="{{ route('loans.return', $loan->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <button class="bg-blue-600 hover:bg-blue-700 text-white text-xs px-4 py-2 rounded-lg transition">
                    Kembalikan
                </button>
            </form>
        @else
            -
        @endif
    </td>

</tr>
@endforeach

    </tbody>
</table>
</div>

@endsection