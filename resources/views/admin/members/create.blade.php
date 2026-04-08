@extends('layouts.admin')

@section('content')

    <div class="card-body">

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('members.store') }}" method="POST">
            @csrf

            <div class="form-group">
    <label>Nama</label>
    <input type="text" name="nama" class="form-control" required>
</div>

<div class="form-group">
    <label>NIS</label>
    <input type="text" name="nis" class="form-control" required>
</div>

<div class="form-group">
    <label>Password</label>
    <input type="password" name="password" class="form-control" required>
</div>

<div class="form-group">
    <label>No Telepon</label>
    <input type="text" name="no_telp" class="form-control" required>
</div>

<div class="form-group">
    <label>Alamat</label>
    <textarea name="alamat" class="form-control"></textarea>
</div>

            <button type="submit" class="btn btn-primary">
                Simpan
            </button>

            <a href="{{ route('members.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@endsection