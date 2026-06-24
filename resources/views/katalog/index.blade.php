@extends('layouts.pelanggan')

@section('content')
<h3 class="mb-1" style="color:#c2185b; font-weight:700;">Katalog Produk Hijab</h3>
<p class="text-muted mb-4">Pilih produk hijab favoritmu</p>

<div class="row g-4">
    @forelse($produk as $p)
    <div class="col-md-4 col-lg-3">
        <div class="card product-card h-100 shadow-sm">
            <div class="card-body">
                <span class="badge bg-light text-dark mb-2">{{ $p->kategori }}</span>
                <h5 class="card-title">{{ $p->nama_produk }}</h5>
                <p class="card-text text-muted small">{{ $p->deskripsi ?? 'Tidak ada deskripsi.' }}</p>
                <p class="price-tag fs-5 mb-1">Rp {{ number_format($p->harga, 0, ',', '.') }}</p>
                <small class="text-success">Stok tersedia: {{ $p->stok }}</small>
            </div>
            <div class="card-footer bg-white border-0 pb-3">
                <button class="btn btn-pink w-100" disabled>
                    <i class="bi bi-cart-plus me-1"></i> Hubungi Admin untuk Beli
                </button>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-warning">Belum ada produk yang tersedia saat ini.</div>
    </div>
    @endforelse
</div>
@endsection