@extends('layouts.admin')

@section('content')

<a href="{{ route('categories.create') }}" class="btn btn-primary mb-3">
    Tambah Kategori
</a>

<table class="table table-bordered">
    <tr>
        <th>No</th>
        <th>Nama Kategori</th>
    </tr>

    @foreach($categories as $category)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $category->nama_kategori }}</td>
    </tr>
    @endforeach
</table>

@endsection