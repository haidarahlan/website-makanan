@extends('layouts.app')

@section('title', 'Detail Pesanan #' . str_pad($order->id, 5, '0', STR_PAD_LEFT))

@section('content')
<div class="mb-3">
    <a href="/orders" class="text-success text-decoration-none">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar Pesanan
    </a>
</div>

<div class="row g-4">
    {{-- Detail Pesanan --}}
    <div class="col-lg-8">
        {{-- Header Status --}}
        @php
            $steps = ['pending', 'diproses', 'dikirim', 'selesai'];
            $currentStep = array_search($order->status, $steps);
            $labels = ['Pesanan Dibuat', 'Diproses', 'Dikirim', 'Selesai'];
            $icons  = ['bag-check', 'gear', 'truck', 'check-circle'];
        @endphp
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3">Status Pesanan</h6>
                <div class="d-flex justify-content-between align-items-center position-relative">
                    {{-- Garis penghubung --}}
                    <div class="position-absolute bg-light"
                         style="height:3px; top:20px; left:10%; right:10%; z-index:0;"></div>
                    <div class="position-absolute bg-success"
                         style="height:3px; top:20px; left:10%;
                                width:{{ $currentStep * 33.3 }}%; z-index:0;
                                transition: width .3s;"></div>
                    @foreach($steps as $i => $step)
                    <div class="text-center position-relative" style="z-index:1; flex:1;">
                        <div class="rounded-circle d-flex align-items-center justify-content-center
                                    mx-auto mb-2
                                    {{ $i <= $currentStep
                                        ? 'bg-success text-white'
                                        : 'bg-light text-muted border' }}"
                             style="width:42px; height:42px;">
                            <i class="bi bi-{{ $icons[$i] }}"></i>
                        </div>
                        <div class="small {{ $i <= $currentStep ? 'fw-bold text-success' : 'text-muted' }}">
                            {{ $labels[$i] }}
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        {{-- Daftar Produk --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-box-seam text-success me-2"></i>
                    Produk Dipesan
                </h6>
            </div>
            <div class="card-body p-0">
                @foreach($order->items as $item)
                <div class="d-flex align-items-center gap-3 p-3
                            {{ !$loop->last ? 'border-bottom' : '' }}">
                    @if($item->product && $item->product->image)
                        <img src="{{ asset('storage/' . $item->product->image) }}"
                             class="rounded" width="60" height="60"
                             style="object-fit:cover; flex-shrink:0;"
                             onerror="this.src='https://via.placeholder.com/60?text=?'">
                    @else
                        <div class="bg-light rounded d-flex align-items-center
                                    justify-content-center flex-shrink-0"
                             style="width:60px;height:60px;">
                            <i class="bi bi-image text-muted"></i>
                        </div>
                    @endif
                    <div class="flex-grow-1">
                        <div class="fw-semibold">
                            {{ $item->product->name ?? 'Produk tidak tersedia' }}
                        </div>
                        <div class="text-muted small">
                            {{ $item->qty }} x Rp {{ number_format($item->price, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="fw-bold">
                        Rp {{ number_format($item->price * $item->qty, 0, ',', '.') }}
                    </div>
                </div>
                @endforeach
            </div>
            <div class="card-footer bg-white p-3">
                <div class="d-flex justify-content-between fw-bold fs-5">
                    <span>Total Pembayaran</span>
                    <span class="text-success">
                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                    </span>
                </div>
                <div class="text-muted small mt-1">
                    <i class="bi bi-cash-coin me-1"></i>Payment on Delivery (COD)
                </div>
            </div>
        </div>
    </div>
    {{-- Info Pengiriman --}}
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-receipt text-success me-2"></i>Info Pesanan
                </h6>
            </div>
            <div class="card-body p-3">
                <table class="table table-borderless table-sm mb-0">
                    <tr>
                        <td class="text-muted ps-0">No. Pesanan</td>
                        <td class="fw-semibold text-end">
                            #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted ps-0">Tanggal</td>
                        <td class="text-end">
                            {{ $order->created_at->format('d M Y, H:i') }}
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted ps-0">Status</td>
                        <td class="text-end">
                            <span class="badge bg-{{ match($order->status) {
                                'pending'  => 'warning',
                                'diproses' => 'primary',
                                'dikirim'  => 'info',
                                'selesai'  => 'success',
                                default    => 'secondary'
                            } }}">{{ ucfirst($order->status) }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted ps-0">Pembayaran</td>
                        <td class="text-end text-success fw-semibold">COD</td>
                    </tr>
                </table>
            </div>
        </div>
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-geo-alt text-success me-2"></i>Alamat Pengiriman
                </h6>
            </div>
            <div class="card-body p-3">
                <p class="fw-semibold mb-1">{{ $order->user->name }}</p>
                <p class="text-muted small mb-1">
                    <i class="bi bi-telephone me-1"></i>{{ $order->phone }}
                </p>
                <p class="text-muted small mb-0">
                    <i class="bi bi-geo-alt me-1"></i>{{ $order->address }}
                </p>
            </div>
        </div>
        <a href="/produk" class="btn btn-success w-100 mt-3">
            <i class="bi bi-shop me-2"></i>Belanja Lagi
        </a>
    </div>
</div>
@endsection