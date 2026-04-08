@extends('layouts.admin')

@section('title','Edit Transaksi')

@section('content')

<h2 class="text-2xl font-bold mb-4">Edit Transaksi</h2>

<form action="{{ route('loan.update',$loan->id) }}" method="POST">
@csrf
@method('PUT')

<div class="mb-3">
<label>Member</label>
<select name="member_id" class="form-control">

@foreach($members as $member)

<option value="{{ $member->id }}"
@if($loan->member_id == $member->id) selected @endif>

{{ $member->user->nama }}

</option>

@endforeach

</select>
</div>

<div class="mb-3">
<label>Buku</label>
<select name="book_id" class="form-control">

@foreach($books as $book)

<option value="{{ $book->id }}"
@if($loan->book_id == $book->id) selected @endif>

{{ $book->judul }}

</option>

@endforeach

</select>
</div>

<div class="mb-3">
<label>Status</label>

<select name="status" class="form-control">

<option value="menunggu" 
@if($loan->status == 'menunggu') selected @endif>
Menunggu
</option>

<option value="dipinjam"
@if($loan->status == 'dipinjam') selected @endif>
Dipinjam
</option>

<option value="menunggu_konfirmasi"
@if($loan->status == 'menunggu_konfirmasi') selected @endif>
Menunggu Konfirmasi
</option>

<option value="dikembalikan"
@if($loan->status == 'dikembalikan') selected @endif>
Dikembalikan
</option>

</select>
</div>

<button class="btn btn-primary">
Update
</button>

<a href="{{ route('admin.laporan') }}" class="btn btn-secondary">
Kembali
</a>

</form>

@endsection