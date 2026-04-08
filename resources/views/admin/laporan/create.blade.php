@extends('layouts.admin')

@section('title','Tambah Transaksi')

@section('content')

<h2 class="text-2xl font-bold mb-4">Tambah Transaksi</h2>

<form action="{{ route('loan.store') }}" method="POST">
@csrf

<div class="mb-3">
<label>Member</label>
<select name="member_id" class="form-control">
    @foreach($members as $member)
    <option value="{{ $member->id }}">
        {{ $member->user->nama }}
    </option>
    @endforeach
</select>
</div>

<div class="mb-3">
<label>Buku</label>
<select name="book_id" class="form-control">
    @foreach($books as $book)
    <option value="{{ $book->id }}">
        {{ $book->judul }}
    </option>
    @endforeach
</select>
</div>

<button class="btn btn-primary">
    Simpan
</button>

<a href="{{ route('admin.laporan') }}" class="btn btn-secondary">
    Kembali
</a>

</form>

@endsection 