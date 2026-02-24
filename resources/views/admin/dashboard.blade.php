@extends('layouts.admin')

@section('content')

<div class="content-header">
    <div class="container-fluid">
        <h4 class="mb-4 font-weight-bold">
            Dashboard Admin
        </h4>
    </div>
</div>

<div class="row">

    <div class="col-lg-4 col-6">
        <div class="small-box bg-gradient-info elevation-3">
            <div class="inner">
                <h3>120</h3>
                <p>Total Buku</p>
            </div>
            <div class="icon">
                <i class="fas fa-book"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-6">
        <div class="small-box bg-gradient-success elevation-3">
            <div class="inner">
                <h3>45</h3>
                <p>Total Anggota</p>
            </div>
            <div class="icon">
                <i class="fas fa-users"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-6">
        <div class="small-box bg-gradient-warning elevation-3">
            <div class="inner">
                <h3>32</h3>
                <p>Total Peminjaman</p>
            </div>
            <div class="icon">
                <i class="fas fa-book-reader"></i>
            </div>
        </div>
    </div>

</div>

<div class="card mt-4 elevation-2">
    <div class="card-body">
        <h5 class="font-weight-bold">
            Selamat Datang, {{ Auth::user()->name }} 👋
        </h5>
        <p class="text-muted mb-0">
            Sistem Manajemen Perpustakaan berbasis Laravel.
        </p>
    </div>
</div>

@endsection