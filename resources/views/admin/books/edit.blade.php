@extends('layouts.admin')

@section('title', 'Edit Buku')

@section('content_header')
    <h1>Edit Buku</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        <form action="{{ route('books.update', $book->id) }}" 
            method="POST" 
            enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Kategori</label>
                <select name="category_id" class="form-control">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ $book->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Judul</label>
                <input type="text"
                       name="judul"
                       value="{{ $book->judul }}"
                       class="form-control"
                       required>
            </div>

            <div class="form-group">
                <label>Gambar</label>

                @if($book->gambar)
                    <div class="mb-2">
                        <img src="{{ asset('storage/'.$book->gambar) }}"
                    style="width:60px;height:90px;object-fit:cover;border-radius:5px;">
                    </div>
                @endif

                <input type="file"
                    name="gambar"
                    class="form-control">
            </div>

            <div class="form-group">
                <label>Penulis</label>
                <input type="text"
                       name="penulis"
                       value="{{ $book->penulis }}"
                       class="form-control"
                       required>
            </div>

            <div class="form-group">
                <label>Penerbit</label>
                <input type="text"
                       name="penerbit"
                       value="{{ $book->penerbit }}"
                       class="form-control"
                       required>
            </div>

            <div class="form-group">
                <label>Tahun Terbit</label>
                <input type="number"
                       name="tahun_terbit"
                       value="{{ $book->tahun_terbit }}"
                       class="form-control"
                       required>
            </div>

            <div class="form-group">
                <label>Stok</label>
                <input type="number"
                       name="stok"
                       value="{{ $book->stok }}"
                       class="form-control"
                       required>
            </div>

            <button type="submit" class="btn btn-primary">
                Update
            </button>

            <a href="{{ route('books.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@stop