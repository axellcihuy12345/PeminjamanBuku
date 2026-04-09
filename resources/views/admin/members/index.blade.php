@extends('layouts.admin') {{-- sesuaikan dengan nama layout admin kamu --}}

@section('content')

<div class="card shadow-sm border-0"">
    <div class="card-header">
        <h3 class="card-title">Data Anggota</h3>
    </div>

    <a href="{{ route('members.create') }}" class="btn btn-primary btn-sm">
        Tambah Anggota
    </a>

    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table table-hover align-middle table-borderless">

            <thead class="bg-light">
                <tr>
                    <th>NIS</th>
                    <th>Nama</th>
                    <th>No Anggota</th>
                    <th>No Telp</th>
                    <th>Alamat</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($members as $member)
                <tr>
                    <td>{{ $member->nis }}</td>
                    <td>{{ $member->user->nama }}</td>
                    <td>{{ $member->no_anggota }}</td>
                    <td>{{ $member->no_telp }}</td>
                    <td>{{ $member->alamat }}</td>
                    <td>
                        <span class="badge badge-success">
                            {{ $member->status }}
                        </span>
                    </td>
                    <td>
                         <a href="{{ route('members.edit',$member->id) }}" 
       class="btn btn-warning btn-sm">
        Edit
    </a>
                        <form action="{{ route('members.destroy',$member->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</div>

@endsection