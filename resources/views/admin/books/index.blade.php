@extends('layouts.admin')

@section('title', 'Data Buku')

@section('content')

<h2 class="mb-4 font-weight-bold">List Buku</h2>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif


<div class="card shadow-sm border-0">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">

        {{-- Search --}}
        <form method="GET" action="" class="w-25">
            <input type="text"
                name="search"
                class="form-control"
                placeholder="Cari Nama Buku">
        </form>

        {{-- Button --}}
        <a href="{{ route('books.create') }}"
           class="btn btn-success">
           Tambah Buku
        </a>

    </div>


    {{-- Table --}}
    <table class="table table-hover align-middle table-borderless">

        <thead class="bg-light">
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Kategori</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Penerbit</th>
                <th>Tahun</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach($books as $book)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>
                    @if($book->gambar)
                    <img src="{{ asset('storage/'.$book->gambar) }}"
                    style="width:60px;height:90px;object-fit:cover;border-radius:5px;">
                    @else
                    -
                    @endif
                </td>

                <td>{{ $book->category->nama_kategori }}</td>

                <td>{{ $book->judul }}</td>

                <td>{{ $book->penulis }}</td>

                <td>{{ $book->penerbit }}</td>

                <td>{{ $book->tahun_terbit }}</td>

                <td>{{ $book->stok }}</td>

                <td>

                    <a href="{{ route('books.edit',$book->id) }}"
                        class="btn btn-success btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('books.destroy',$book->id) }}"
                        method="POST"
                        class="d-inline">

                        @csrf
                        @method('DELETE')

                        <button onclick="return confirm('Yakin hapus?')"
                            class="btn btn-danger btn-sm">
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