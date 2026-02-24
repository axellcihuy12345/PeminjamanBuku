@extends('layouts.admin')

@section('content')

<form action="{{ route('categories.store') }}" method="POST">
    @csrf

    <div class="form-group">
        <label>Nama Kategori</label>
        <input type="text" name="nama_kategori" class="form-control">
    </div>

    <button class="btn btn-success">Simpan</button>
</form>

@endsection