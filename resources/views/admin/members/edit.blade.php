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

        <form action="{{ route('members.update', $member->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>NIS</label>
                <input type="text" name="nis" class="form-control"
                       value="{{ $member->nis }}" required>
            </div>

            <div class="form-group">
    <label>Nama</label>
    <input type="text" name="nama" class="form-control"
        value="{{ $member->user->nama }}" required>
</div>

            <div class="form-group">
                <label>No Telepon</label>
                <input type="text" name="no_telp" class="form-control"
                       value="{{ $member->no_telp }}" required>
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control" rows="3" required>{{ $member->alamat }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                Update
            </button>

            <a href="{{ route('members.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@endsection