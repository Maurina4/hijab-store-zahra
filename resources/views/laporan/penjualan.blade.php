@extends('layouts.app')

@section('content')
<h3 class="card-title-pink">Laporan Penjualan</h3>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card text-center p-3">
            <small class="text-muted">Total Transaksi</small>
            <h3 class="fw-bold">{{ $totalTransaksi }}</h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center p-3">
            <small class="text-muted">Total Penjualan</small>
            <h3 class="fw-bold">Rp {{ number_format($totalPenjualan,0,',','.') }}</h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center p-3">
            <small class="text-muted">Rata-rata/Transaksi</small>
            <h3 class="fw-bold">Rp {{ number_format($rataRata,0,',','.') }}</h3>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-light"><strong>Data Transaksi</strong></div>
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>No Transaksi</th><th>Tanggal</th><th>Pelanggan</th><th>Total Bayar</th></tr></thead>
            <tbody>
                @foreach($transaksi as $t)
                <tr>
                    <td>TRX{{ str_pad($t->id_transaksi, 4, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $t->tanggal }}</td>
                    <td>{{ $t->pelanggan->nama ?? 'Umum' }}</td>
                    <td>Rp {{ number_format($t->total_bayar,0,',','.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection