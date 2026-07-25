@extends('layouts.app')

@section('title', $product->name)

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/home" class="text-success">Home</a></li>
        <li class="breadcrumb-item"><a href="/produk" class="text-success">Produk</a></li>
        <li class="breadcrumb-item active">{{ $product->name }}</li>
    </ol>
</nav>

<div class="row g-4">
    {{-- Foto --}}
    <div class="col-md-5">
        <div class="card border-0 shadow-sm overflow-hidden">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}"
                     class="img-fluid"
                     style="max-height:380px; object-fit:cover; width:100%;"
                     onerror="this.src='https://via.placeholder.com/500x380?text=No+Image'">
            @else
                <div class="d-flex align-items-center justify-content-center bg-light"
                     style="height:300px;">
                    <i class="bi bi-image text-muted" style="font-size:4rem;"></i>
                </div>
            @endif
        </div>
    </div>
    {{-- Info Produk --}}
    <div class="col-md-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle mb-2">
                    {{ $product->category->name ?? '-' }}
                </span>
                <h3 class="fw-bold mb-2">{{ $product->name }}</h3>
                <h4 class="text-success fw-bold mb-3">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </h4>
                @if($product->description)
                    <p class="text-muted mb-3">{{ $product->description }}</p>
                @endif
                <div class="d-flex align-items-center gap-2 mb-4">
                    <i class="bi bi-box-seam text-muted"></i>
                    <span class="text-muted">Stok:</span>
                    @if($product->stock <= 0)
                        <span class="badge bg-danger">Habis</span>
                    @elseif($product->stock <= 5)
                        <span class="badge bg-warning text-dark">{{ $product->stock }} tersisa</span>
                    @else
                        <span class="badge bg-success">{{ $product->stock }} tersedia</span>
                    @endif
                </div>
                @if($product->stock > 0)
                    <form method="POST" action="{{ route('cart.add', $product->id) }}"
                          class="d-flex gap-2 align-items-center">
                        @csrf
                        <button type="submit" class="btn btn-success px-4">
                            <i class="bi bi-cart-plus me-2"></i>Tambah ke Keranjang
                        </button>
                        <a href="/cart" class="btn btn-outline-success px-4">
                            <i class="bi bi-cart3 me-2"></i>Lihat Keranjang
                        </a>
                    </form>
                @else
                    <button class="btn btn-secondary" disabled>
                        <i class="bi bi-x-circle me-2"></i>Stok Habis
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Produk Terkait --}}
@if($related->isNotEmpty())
<div class="mt-5">
    <h5 class="fw-bold mb-3">Produk Serupa</h5>
    <div class="row row-cols-2 row-cols-md-4 g-3">
        @foreach($related as $item)
        <div class="col">
            <div class="card h-100 border-0 shadow-sm">
                @if($item->image)
                    <img src="{{ asset('storage/' . $item->image) }}"
                         class="card-img-top"
                         style="height:140px; object-fit:cover;"
                         onerror="this.src='https://via.placeholder.com/300x140?text=No+Image'">
                @else
                    <div class="bg-light d-flex align-items-center justify-content-center"
                         style="height:140px;">
                        <i class="bi bi-image text-muted fs-3"></i>
                    </div>
                @endif
                <div class="card-body p-2">
                    <h6 style="font-size:.85rem;" class="mb-1">{{ $item->name }}</h6>
                    <p class="fw-bold text-success small mb-2">
                        Rp {{ number_format($item->price, 0, ',', '.') }}
                    </p>
                    <a href="/produk/{{ $item->id }}"
                       class="btn btn-outline-success btn-sm w-100">Lihat</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif
@endsection