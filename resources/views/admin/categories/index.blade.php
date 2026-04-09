@extends('layouts.admin')

@section('content')

<a href="{{ route('categories.create') }}" class="btn btn-primary mb-3">
    Tambah Kategori
</a>

<table class="table table-hover table-borderless align-middle">

    <thead class="table-light">
        <tr>
            <th>No</th>
            <th>Nama Kategori</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach($categories as $category)

        <tr>
            <td>{{ $loop->iteration }}</td>

            <td>{{ $category->nama_kategori }}</td>

            <td>

                <!-- EDIT -->
                <a href="{{ route('categories.edit', $category->id) }}"
                   class="btn btn-sm btn-warning">
                   Edit
                </a>

                <!-- HAPUS -->
                <form action="{{ route('categories.destroy', $category->id) }}"
                      method="POST"
                      class="d-inline">

                    @csrf
                    @method('DELETE')

                    <button onclick="return confirm('Yakin hapus?')"
                            class="btn btn-sm btn-danger">
                        Hapus
                    </button>

                </form>

            </td>
        </tr>

        @endforeach
    </tbody>

</table>

@endsection