@extends('layouts.app')

@section('content')
<h3 class="card-title-pink">Transaksi Penjualan</h3>
<p class="text-muted">Catat transaksi penjualan produk</p>

<div class="card mb-4">
    <div class="card-header bg-light"><strong>Form Transaksi Baru</strong></div>
    <div class="card-body">
        <form method="POST" action="{{ route('transaksi.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Pelanggan</label>
                <select name="id_pelanggan" class="form-select" required>
                    <option value="">Pilih pelanggan</option>
                    @foreach($pelanggan as $pl)
                        <option value="{{ $pl->id_pelanggan }}">{{ $pl->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div id="itemWrapper">
                <div class="row g-2 mb-2 item-row">
                    <div class="col-md-6">
                        <select name="id_produk[]" class="form-select" required>
                            <option value="">Pilih produk</option>
                            @foreach($produk as $p)
                                <option value="{{ $p->id_produk }}">{{ $p->nama_produk }} - Rp {{ number_format($p->harga,0,',','.') }} (Stok: {{ $p->stok }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <input type="number" name="jumlah[]" class="form-control" placeholder="Jumlah" min="1" required>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-outline-danger w-100 removeRow"><i class="bi bi-x"></i></button>
                    </div>
                </div>
            </div>

            <button type="button" id="addRow" class="btn btn-outline-secondary btn-sm mb-3">+ Tambah Produk</button>
            <br>
            <button type="submit" class="btn btn-pink">Simpan Transaksi</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header bg-light"><strong>Riwayat Transaksi</strong></div>
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>No Transaksi</th><th>Tanggal</th><th>Pelanggan</th><th>Detail Produk</th><th>Total Bayar</th></tr></thead>
            <tbody>
                @foreach($transaksi as $t)
                <tr>
                    <td>TRX{{ str_pad($t->id_transaksi, 4, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $t->tanggal }}</td>
                    <td>{{ $t->pelanggan->nama ?? 'Umum' }}</td>
                    <td>@foreach($t->detail as $d)<div>{{ $d->produk->nama_produk }} x{{ $d->jumlah }}</div>@endforeach</td>
                    <td>Rp {{ number_format($t->total_bayar,0,',','.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
document.getElementById('addRow').addEventListener('click', function () {
    const wrapper = document.getElementById('itemWrapper');
    const row = wrapper.querySelector('.item-row').cloneNode(true);
    row.querySelectorAll('input').forEach(i => i.value = '');
    wrapper.appendChild(row);
});
document.getElementById('itemWrapper').addEventListener('click', function (e) {
    if (e.target.closest('.removeRow')) {
        const rows = document.querySelectorAll('.item-row');
        if (rows.length > 1) e.target.closest('.item-row').remove();
    }
});
</script>
@endsection