@extends('layouts.siswa')

@section('title', 'Dashboard')

@section('content')

<!-- Statistik -->
<div class="row g-4">

    <!-- Buku Dipinjam -->
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body d-flex justify-content-between align-items-center">

                <div>
                    <p class="text-muted mb-1">Buku Aktif Dipinjam</p>
                    <h3 class="fw-bold text-warning">
                        {{ $totalDipinjam ?? 0 }}
                    </h3>
                </div>

                <div class="fs-1">📚</div>

            </div>
        </div>
    </div>

    <!-- Buku Dikembalikan -->
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body d-flex justify-content-between align-items-center">

                <div>
                    <p class="text-muted mb-1">Buku Dikembalikan</p>
                    <h3 class="fw-bold text-success">
                        {{ $totalDikembalikan ?? 0 }}
                    </h3>
                </div>

                <div class="fs-1">✅</div>

            </div>
        </div>
    </div>

    <!-- Menunggu -->
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body d-flex justify-content-between align-items-center">

                <div>
                    <p class="text-muted mb-1">Menunggu Persetujuan</p>
                    <h3 class="fw-bold text-primary">
                        {{ $totalMenunggu ?? 0 }}
                    </h3>
                </div>

                <div class="fs-1">⏳</div>

            </div>
        </div>
    </div>

</div>


<!-- Welcome Card -->
<div class="card mt-4 shadow-sm border-0">
    <div class="card-body">

        <h5 class="fw-semibold">
            Halo, {{ auth()->user()->nama }} 👋
        </h5>

        <p class="text-muted">
            Selamat datang di sistem perpustakaan. Kamu bisa meminjam buku,
            melihat riwayat peminjaman, dan mengelola buku yang sedang kamu pinjam.
        </p>

        <a href="/buku" class="btn btn-primary">
            Lihat Daftar Buku
        </a>

    </div>
</div>

@endsection