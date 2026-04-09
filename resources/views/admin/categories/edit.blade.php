@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('content')

<h4 class="mb-4">Edit Kategori</h4>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <form action="{{ route('categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- INPUT -->
            <div class="mb-3">
                <label class="form-label">Nama Kategori</label>
                <input type="text"
                       name="nama_kategori"
                       value="{{ old('nama_kategori', $category->nama_kategori) }}"
                       class="form-control @error('nama_kategori') is-invalid @enderror">

                @error('nama_kategori')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- BUTTON -->
            <div class="d-flex gap-2">
                <button class="btn btn-primary">Update</button>

                <a href="{{ route('categories.index') }}"
                   class="btn btn-secondary">
                   Kembali
                </a>
            </div>

        </form>

    </div>
</div>

@endsection