@extends('layouts.app')

@section('content')
<h3 class="card-title-pink">Laporan Stok Barang</h3>

<div class="card">
    <div class="card-header bg-light"><strong>Data Stok Inventory</strong></div>
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Kode</th><th>Nama Produk</th><th>Kategori</th><th>Stok</th><th>Status</th></tr></thead>
            <tbody>
                @foreach($produk as $p)
                <tr>
                    <td>{{ $p->kode_produk }}</td>
                    <td>{{ $p->nama_produk }}</td>
                    <td>{{ $p->kategori }}</td>
                    <td>{{ $p->stok }}</td>
                    <td><span class="badge {{ $p->stok <= 10 ? 'bg-danger' : 'bg-success' }}">{{ $p->stok <= 10 ? 'Rendah' : 'Aman' }}</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection