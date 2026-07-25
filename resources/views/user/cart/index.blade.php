@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<h4 class="fw-bold mb-4">
    <i class="bi bi-cart3 text-success me-2"></i>Keranjang Belanja
</h4>

@if(empty($cart))
    <div class="card border-0 shadow-sm">
        <div class="card-body text-center py-5">
            <i class="bi bi-cart-x fs-1 text-muted"></i>
            <h5 class="mt-3 text-muted">Keranjang kamu kosong</h5>
            <p class="text-muted">Yuk belanja sembako dulu!</p>
            <a href="/produk" class="btn btn-success px-4">
                <i class="bi bi-shop me-2"></i>Lihat Produk
            </a>
        </div>
    </div>
@else
    <div class="row g-4">
        {{-- Tabel Cart --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    @foreach($cart as $id => $item)
                    <div class="d-flex align-items-center gap-3 p-3
                                {{ !$loop->last ? 'border-bottom' : '' }}">
                        {{-- Foto --}}
                        @if($item['image'])
                            <img src="{{ asset('storage/' . $item['image']) }}"
                                 class="rounded" width="70" height="70"
                                 style="object-fit:cover; flex-shrink:0;"
                                 onerror="this.src='https://via.placeholder.com/70?text=?'">
                        @else
                            <div class="bg-light rounded d-flex align-items-center
                                        justify-content-center flex-shrink-0"
                                 style="width:70px;height:70px;">
                                <i class="bi bi-image text-muted fs-4"></i>
                            </div>
                        @endif
                        {{-- Info --}}
                        <div class="flex-grow-1">
                            <h6 class="mb-0 fw-semibold">{{ $item['name'] }}</h6>
                            <p class="text-success fw-bold mb-0">
                                Rp {{ number_format($item['price'], 0, ',', '.') }}
                            </p>
                        </div>
                        {{-- Update Qty --}}
                        <form method="POST"
                              action="{{ route('cart.update', $id) }}"
                              class="d-flex align-items-center gap-2">
                            @csrf
                            <input type="number" name="qty"
                                   value="{{ $item['qty'] }}" min="1"
                                   class="form-control form-control-sm text-center"
                                   style="width:65px;">
                            <button type="submit"
                                    class="btn btn-sm btn-outline-secondary"
                                    title="Update">
                                <i class="bi bi-arrow-clockwise"></i>
                            </button>
                        </form>
                        {{-- Subtotal --}}
                        <div class="text-end" style="min-width:110px;">
                            <div class="fw-bold text-dark">
                                Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}
                            </div>
                            <small class="text-muted">
                                {{ $item['qty'] }} x Rp {{ number_format($item['price'], 0, ',', '.') }}
                            </small>
                        </div>
                        {{-- Hapus --}}
                        <form method="POST"
                              action="{{ route('cart.remove', $id) }}"
                              onsubmit="return confirm('Hapus produk ini?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    class="btn btn-sm btn-outline-danger"
                                    title="Hapus">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="mt-3">
                <a href="/produk" class="btn btn-outline-success">
                    <i class="bi bi-arrow-left me-1"></i>Lanjut Belanja
                </a>
            </div>
        </div>
        {{-- Ringkasan --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Ringkasan Pesanan</h5>
                    @foreach($cart as $item)
                    <div class="d-flex justify-content-between small text-muted mb-1">
                        <span>{{ Str::limit($item['name'], 25) }} x{{ $item['qty'] }}</span>
                        <span>Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</span>
                    </div>
                    @endforeach
                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5 mb-4">
                        <span>Total</span>
                        <span class="text-success">
                            Rp {{ number_format($total, 0, ',', '.') }}
                        </span>
                    </div>
                    <a href="/checkout" class="btn btn-success w-100 py-2">
                        <i class="bi bi-bag-check me-2"></i>Proses Checkout
                    </a>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection