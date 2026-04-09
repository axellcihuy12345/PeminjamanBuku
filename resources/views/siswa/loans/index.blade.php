@extends('layouts.siswa')

@section('title', 'Buku Saya')

@section('content')

<!-- INFO -->
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card p-3 shadow-sm">
            <small class="text-muted">Sedang Dipinjam</small>
            <h4 class="text-warning">
                {{ $loans->where('status','dipinjam')->count() }}
            </h4>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3 shadow-sm">
            <small class="text-muted">Sudah Dikembalikan</small>
            <h4 class="text-success">
                {{ $loans->where('status','dikembalikan')->count() }}
            </h4>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3 shadow-sm">
            <small class="text-muted">Menunggu</small>
            <h4 class="text-primary">
                {{ $loans->whereIn('status',['menunggu','menunggu_konfirmasi'])->count() }}
            </h4>
        </div>
    </div>

</div>

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<div class="card shadow-sm">
<div class="card-body p-0">

<table class="table table-hover mb-0">

<thead class="table-light">
<tr>
    <th>Buku</th>
    <th>Tgl Pinjam</th>
    <th>Batas</th>
    <th>Pengembalian</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>

@foreach($loans as $loan)
<tr>

<td>
    <div class="d-flex gap-3 align-items-center">
        <img src="{{ asset('storage/'.$loan->book->gambar) }}"
             width="50" class="rounded">

        <div>
            <strong>{{ $loan->book->judul }}</strong><br>
            <small class="text-muted">{{ $loan->book->penulis }}</small>
        </div>
    </div>
</td>

<td>{{ $loan->tanggal_pinjam }}</td>
<td>{{ $loan->tanggal_kembali }}</td>

<td>
    {{ $loan->tanggal_pengembalian ?? '-' }}
</td>

<td>
    @if($loan->status == 'dipinjam')
        <span class="badge bg-warning">Dipinjam</span>
    @elseif($loan->status == 'dikembalikan')
        <span class="badge bg-success">Dikembalikan</span>
    @elseif($loan->status == 'menunggu')
        <span class="badge bg-primary">Menunggu</span>
    @elseif($loan->status == 'menunggu_konfirmasi')
        <span class="badge bg-info">Konfirmasi</span>
    @endif
</td>

<td>
    @if($loan->status == 'dipinjam')
        <form action="{{ route('loans.return',$loan->id) }}" method="POST">
            @csrf
            @method('PATCH')
            <button class="btn btn-sm btn-dark">Kembalikan</button>
        </form>
    @endif
</td>

</tr>
@endforeach

</tbody>

</table>

</div>
</div>

@endsection