@extends('layouts.app')

@section('content')
<h3 class="card-title-pink">Manajemen Produk</h3>
<p class="text-muted">Kelola data produk hijab</p>

<div class="card mb-4">
    <div class="card-header bg-light"><strong>Form Input Produk</strong></div>
    <div class="card-body">
        <form method="POST" action="{{ route('produk.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Kode Produk</label>
                    <input type="text" name="kode_produk" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="nama_produk" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-select" required>
                        <option value="">Pilih kategori</option>
                        <option value="Segi Empat">Segi Empat</option>
                        <option value="Pashmina">Pashmina</option>
                        <option value="Instan">Instan</option>
                        <option value="Bergo">Bergo</option>
                        <option value="Sport">Sport</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Harga</label>
                    <input type="number" name="harga" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Jumlah Stok</label>
                    <input type="number" name="stok" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Deskripsi Produk</label>
                    <textarea name="deskripsi" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-pink mt-3">Simpan</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header bg-light"><strong>Data Produk</strong></div>
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr><th>Kode</th><th>Nama Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @foreach($produk as $p)
                <tr>
                    <td>{{ $p->kode_produk }}</td>
                    <td>{{ $p->nama_produk }}</td>
                    <td>{{ $p->kategori }}</td>
                    <td>Rp {{ number_format($p->harga,0,',','.') }}</td>
                    <td>
                        <span class="badge {{ $p->stok <= 10 ? 'badge-rendah' : 'badge-aman' }}">{{ $p->stok }}</span>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal{{ $p->id_produk }}">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <form action="{{ route('produk.destroy', $p->id_produk) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>

                <div class="modal fade" id="editModal{{ $p->id_produk }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form method="POST" action="{{ route('produk.update', $p->id_produk) }}">
                                @csrf @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Produk</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Kode Produk</label>
                                        <input type="text" name="kode_produk" class="form-control" value="{{ $p->kode_produk }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Nama Produk</label>
                                        <input type="text" name="nama_produk" class="form-control" value="{{ $p->nama_produk }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Kategori</label>
                                        <select name="kategori" class="form-select" required>
                                            @foreach(['Segi Empat','Pashmina','Instan','Bergo','Sport'] as $kat)
                                                <option value="{{ $kat }}" {{ $p->kategori == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Harga</label>
                                        <input type="number" name="harga" class="form-control" value="{{ $p->harga }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Jumlah Stok</label>
                                        <input type="number" name="stok" class="form-control" value="{{ $p->stok }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Deskripsi</label>
                                        <textarea name="deskripsi" class="form-control" rows="2">{{ $p->deskripsi }}</textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-pink">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection