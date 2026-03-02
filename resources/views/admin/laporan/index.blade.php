@extends('layouts.admin')

@section('content')

<h2 class="text-2xl font-bold mb-6">Laporan Peminjaman</h2>

<div class="grid grid-cols-2 gap-6 mb-6">
    <div class="bg-white p-6 shadow rounded">
        <h3>Total Dipinjam</h3>
        <p class="text-3xl font-bold text-yellow-600">
            {{ $totalDipinjam }}
        </p>
    </div>

    <div class="bg-white p-6 shadow rounded">
        <h3>Total Dikembalikan</h3>
        <p class="text-3xl font-bold text-green-600">
            {{ $totalDikembalikan }}
        </p>
    </div>
</div>

<canvas id="loanChart" height="100"></canvas>

<table class="w-full bg-white shadow rounded mt-6">
    <thead>
        <tr class="border-b">
            <th class="p-3 text-left">Member</th>
            <th class="p-3 text-left">Buku</th>
            <th class="p-3 text-left">Tanggal Pinjam</th>
            <th class="p-3 text-left">Status</th>
            <th class="p-3 text-left">aksi</th>
        </tr>
    </thead>
    <tbody>
@foreach($loans as $loan)
    <tr class="border-b">
        <td class="p-3">{{ $loan->member->user_id ?? '-' }}</td>
        <td class="p-3">{{ $loan->book->judul }}</td>
        <td class="p-3">{{ $loan->tanggal_pinjam }}</td>

        <td class="p-3">
            {{ $loan->status }}
        </td>

        <td class="p-3">

            {{-- ACC Pinjam --}}
            @if($loan->status == 'menunggu')
                <form action="{{ route('loan.approve', $loan->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button class="bg-green-500 text-white px-3 py-1 rounded">
                        ACC Pinjam
                    </button>
                </form>
            @endif

            {{-- ACC Kembali --}}
            @if($loan->status == 'menunggu_konfirmasi')
                <form action="{{ route('loan.approveReturn', $loan->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button class="bg-blue-500 text-white px-3 py-1 rounded">
                        ACC Kembali
                    </button>
                </form>
            @endif

        </td>
    </tr>
@endforeach
</tbody>
</table>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('loanChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($statistik->pluck('bulan')) !!},
        datasets: [{
            label: 'Jumlah Peminjaman per Bulan',
            data: {!! json_encode($statistik->pluck('total')) !!},
            borderWidth: 1
        }]
    }
});
</script>
@endsection