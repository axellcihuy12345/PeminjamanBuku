@extends('layouts.admin')

@section('title', 'Laporan Peminjaman')

@section('content')

<h2 class="text-2xl font-bold mb-4">Laporan Peminjaman</h2>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<a href="{{ route('loan.create') }}" class="btn btn-primary mb-3">
    Tambah Transaksi
</a>

<div class="card    p-3 shadow-sm">
<table class="table table-hover align-middle table-borderless">

    <thead class="bg-light">
        <tr>
            <th>Member</th>
            <th>Buku</th>
            <th>Tanggal Pinjam</th>
            <th>Tanggal Kembali</th>
            <th>Tanggal Pengembalian</th>
            <th>Status</th>
            <th width="220">Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach($loans as $loan)
        <tr>

            <td>{{ $loan->member->user->nama ?? '-' }}</td>
            <td>{{ $loan->book->judul }}</td>
            <td>{{ $loan->tanggal_pinjam }}</td>
            <td>{{ $loan->tanggal_kembali }}</td>
            <td>{{ $loan->tanggal_pengembalian }}</td>
            
            <td>
                <span class="badge
                    @if($loan->status == 'menunggu') bg-warning
                    @elseif($loan->status == 'dipinjam') bg-info
                    @elseif($loan->status == 'dikembalikan') bg-success
                    @elseif($loan->status == 'menunggu_konfirmasi') bg-primary
                    @endif
                ">
                    {{ $loan->status }}
                </span>
            </td>

            <td>

                {{-- ACC PINJAM --}}
                @if($loan->status == 'menunggu')
                <form action="{{ route('loan.approve',$loan->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-success btn-sm">
                        ACC Pinjam
                    </button>
                </form>
                @endif


                {{-- ACC KEMBALI --}}
                @if($loan->status == 'menunggu_konfirmasi')
                <form action="{{ route('loan.approveReturn',$loan->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-primary btn-sm">
                        ACC Kembali
                    </button>
                </form>
                @endif


                <a href="{{ route('loan.edit',$loan->id) }}" class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="{{ route('loan.destroy',$loan->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">
                        Hapus
                    </button>
                </form>

            </td>

        </tr>
        @endforeach
    </tbody>
</table>
</div>

@endsection