@extends('layouts.app')

@section('content')
<h3 class="card-title-pink">Manajemen Stok</h3>
<p class="text-muted">Kelola stok masuk dan keluar</p>

<div class="card mb-4">
    <div class="card-header bg-light"><strong>Form Input Stok</strong></div>
    <div class="card-body">
        <form method="POST" action="{{ route('stok.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Pilih Produk</label>
                    <select name="id_produk" class="form-select" required>
                        <option value="">Pilih produk</option>
                        @foreach($produk as $p)
                            <option value="{{ $p->id_produk }}">{{ $p->nama_produk }} ({{ $p->kode_produk }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label d-block">Jenis Transaksi</label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="jenis" value="masuk" checked required>
                        <label class="form-check-label">Barang Masuk</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="jenis" value="keluar">
                        <label class="form-check-label">Barang Keluar</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Jumlah</label>
                    <input type="number" name="jumlah" class="form-control" min="1" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" required>
                </div>
            </div>
            <button type="submit" class="btn btn-pink mt-3">Simpan</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header bg-light"><strong>Riwayat Stok</strong></div>
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Kode Produk</th><th>Nama Produk</th><th>Jenis</th><th>Jumlah</th><th>Tanggal</th></tr></thead>
            <tbody>
                @foreach($riwayat as $r)
                <tr>
                    <td>{{ $r->produk->kode_produk }}</td>
                    <td>{{ $r->produk->nama_produk }}</td>
                    <td><span class="badge {{ $r->jenis == 'masuk' ? 'bg-success' : 'bg-danger' }}">{{ ucfirst($r->jenis) }}</span></td>
                    <td>{{ $r->jumlah }}</td>
                    <td>{{ $r->tanggal }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection