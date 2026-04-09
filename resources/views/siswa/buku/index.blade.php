@extends('layouts.siswa')

@section('title', 'Daftar Buku')

@section('content')

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<!-- FILTER -->
<form method="GET" class="row g-2 mb-3">

    <div class="col-md-4">
        <input type="text" name="search" value="{{ request('search') }}"
            class="form-control" placeholder="Cari judul buku...">
    </div>

    <div class="col-md-3">
        <select name="category" class="form-select">
            <option value="">Semua Kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ request('category') == $category->id ? 'selected' : '' }}>
                    {{ $category->nama_kategori }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-2">
        <button class="btn btn-primary w-100">Cari</button>
    </div>

</form>

<!-- TABLE -->
<div class="card shadow-sm">
<div class="card-body p-0">

<table class="table table-hover mb-0">

    <thead class="table-light">
        <tr>
            <th>Buku</th>
            <th>Kategori</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>

        @foreach ($books as $book)
        <tr>

            <!-- BUKU -->
            <td>
                <div class="d-flex gap-3 align-items-center">

                    @if($book->gambar)
                        <img src="{{ asset('storage/'.$book->gambar) }}"
                             width="60" class="rounded">
                    @else
                        <div class="bg-light text-muted d-flex align-items-center justify-content-center"
                             style="width:60px;height:80px;">No Img</div>
                    @endif

                    <div>
                        <strong>{{ $book->judul }}</strong><br>
                        <small class="text-muted">{{ $book->penulis }}</small><br>
                        <small class="text-secondary">
                            {{ $book->penerbit }} • {{ $book->tahun_terbit }}
                        </small>
                    </div>

                </div>
            </td>

            <!-- KATEGORI -->
            <td>
                <span class="badge bg-primary">
                    {{ $book->category->nama_kategori ?? '-' }}
                </span>
            </td>

            <!-- STOK -->
            <td>
                @if($book->stok > 0)
                    <span class="text-success fw-semibold">
                        {{ $book->stok }} tersedia
                    </span>
                @else
                    <span class="text-danger fw-semibold">
                        Stok habis
                    </span>
                @endif
            </td>

            <!-- AKSI -->
            <td>
                @if($book->stok > 0)
                    <form action="{{ route('loans.store', $book->id) }}" method="POST">
                        @csrf
                        <button class="btn btn-sm btn-primary">Pinjam</button>
                    </form>
                @else
                    <button class="btn btn-sm btn-secondary" disabled>Tidak tersedia</button>
                @endif
            </td>

        </tr>
        @endforeach

    </tbody>

</table>

</div>
</div>

@endsection