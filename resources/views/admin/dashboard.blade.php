@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')

<h2 class="mb-4 text-gray-800 font-bold text-2xl">Dashboard Admin</h2>

<div class="row">

    <!-- Total Buku -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info shadow">
            <div class="inner">
                <h3>{{ $totalBuku ?? 0 }}</h3>
                <p>Total Buku</p>
            </div>
            <div class="icon">
                <i class="fas fa-book"></i>
            </div>
            <a href="{{ route('books.index') }}" class="small-box-footer">
                Detail <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- Total Anggota -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success shadow">
            <div class="inner">
                <h3>{{ $totalMember ?? 0 }}</h3>
                <p>Total Anggota</p>
            </div>
            <div class="icon">
                <i class="fas fa-users"></i>
            </div>
            <a href="{{ route('members.index') }}" class="small-box-footer">
                Detail <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- Total Peminjaman -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning shadow">
            <div class="inner">
                <h3>{{ $totalPeminjaman ?? 0 }}</h3>
                <p>Total Peminjaman</p>
            </div>
            <div class="icon">
                <i class="fas fa-hand-holding-book"></i>
            </div>
            <a href="{{ route('admin.laporan') }}" class="small-box-footer">
                Detail <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- Menunggu Persetujuan -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger shadow">
            <div class="inner">
                <h3>{{ $totalMenunggu ?? 0 }}</h3>
                <p>Menunggu Persetujuan</p>
            </div>
            <div class="icon">
                <i class="fas fa-clock"></i>
            </div>
            <a href="{{ route('admin.laporan') }}" class="small-box-footer">
                Detail <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

</div>

<!-- Welcome Section -->
<div class="card shadow mt-4">
    <div class="card-body d-flex justify-content-between align-items-center">
        <div>
            <h5 class="card-title">Selamat Datang, {{ auth()->user()->username }} 👋</h5>
            <p class="card-text text-muted">
                Sistem Peminjaman Buku .
            </p>
        </div>
    </div>
</div>

@endsection