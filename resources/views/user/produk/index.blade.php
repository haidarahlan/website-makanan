@extends('layouts.app')

@section('title', 'Produk Sembako')

@section('content')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">
            <i class="bi bi-shop text-success me-2"></i>Produk Sembako
        </h4>
        <small class="text-muted">
            {{ $products->total() }} produk ditemukan
            @if(request('search'))
                untuk "<strong>{{ request('search') }}</strong>"
            @endif
        </small>
    </div>
</div>

{{-- Filter & Search --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-3">
        <form method="GET" action="/produk" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label small fw-semibold mb-1">Cari Produk</label>
                <div class="input-group">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-search text-muted"></i>
                    </span>
                    <input type="text" name="search" class="form-control border-start-0"
                           placeholder="Nama produk..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold mb-1">Kategori</label>
                <select name="category" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}"
                            {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-success flex-grow-1">
                    <i class="bi bi-funnel me-1"></i>Filter
                </button>
                @if(request('search') || request('category'))
                    <a href="/produk" class="btn btn-outline-secondary">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Produk Grid --}}
@if($products->isEmpty())
    <div class="card border-0 shadow-sm">
        <div class="card-body text-center py-5">
            <i class="bi bi-search fs-1 text-muted"></i>
            <h5 class="mt-3 text-muted">Produk tidak ditemukan</h5>
            <p class="text-muted">Coba kata kunci lain atau pilih kategori yang berbeda.</p>
            <a href="/produk" class="btn btn-outline-success">Lihat Semua Produk</a>
        </div>
    </div>
@else
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
        @foreach($products as $product)
        <div class="col">
            <div class="card h-100 border-0 shadow-sm">
                {{-- Gambar --}}
                <a href="/produk/{{ $product->id }}">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}"
                             class="card-img-top"
                             style="height:170px; object-fit:cover;"
                             onerror="this.src='https://via.placeholder.com/300x170?text=No+Image'">
                    @else
                        <div class="d-flex align-items-center justify-content-center bg-light"
                             style="height:170px;">
                            <i class="bi bi-image text-muted" style="font-size:2.5rem;"></i>
                        </div>
                    @endif
                </a>
                <div class="card-body p-3 d-flex flex-column">
                    {{-- Kategori badge --}}
                    <span class="badge bg-success bg-opacity-10 text-success
                                 border border-success-subtle mb-1"
                          style="font-size:.7rem; width:fit-content;">
                        {{ $product->category->name ?? '-' }}
                    </span>
                    {{-- Nama --}}
                    <h6 class="card-title mb-1" style="font-size:.9rem; line-height:1.3;">
                        <a href="/produk/{{ $product->id }}"
                           class="text-dark text-decoration-none">
                            {{ $product->name }}
                        </a>
                    </h6>
                    {{-- Harga --}}
                    <p class="fw-bold text-success mb-2">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </p>
                    {{-- Stok --}}
                    <p class="text-muted small mb-3">
                        Stok:
                        @if($product->stock <= 5)
                            <span class="text-danger fw-semibold">{{ $product->stock }} tersisa</span>
                        @else
                            {{ $product->stock }}
                        @endif
                    </p>
                    {{-- Tombol --}}
                    <div class="mt-auto d-flex gap-1">
                        <a href="/produk/{{ $product->id }}"
                           class="btn btn-outline-success btn-sm flex-grow-1">
                            <i class="bi bi-eye"></i> Detail
                        </a>
                        <form method="POST" action="{{ route('cart.add', $product->id) }}">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm"
                                    {{ $product->stock <= 0 ? 'disabled' : '' }}
                                    title="Tambah ke keranjang">
                                <i class="bi bi-cart-plus"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-4">
        {{ $products->links() }}
    </div>
@endif
@endsection