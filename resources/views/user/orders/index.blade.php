@extends('layouts.app')

@section('title', 'Pesanan Saya')

@section('content')
<h4 class="fw-bold mb-4">
    <i class="bi bi-bag-check text-success me-2"></i>Pesanan Saya
</h4>

@if($orders->isEmpty())
    <div class="card border-0 shadow-sm">
        <div class="card-body text-center py-5">
            <i class="bi bi-bag-x fs-1 text-muted"></i>
            <h5 class="mt-3 text-muted">Belum ada pesanan</h5>
            <p class="text-muted">Yuk mulai belanja sembako!</p>
            <a href="/produk" class="btn btn-success px-4">
                <i class="bi bi-shop me-2"></i>Belanja Sekarang
            </a>
        </div>
    </div>
@else
    <div class="d-flex flex-column gap-3">
        @foreach($orders as $order)
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <div class="col-md-3">
                        <div class="text-muted small">No. Pesanan</div>
                        <div class="fw-bold">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</div>
                        <div class="text-muted small mt-1">
                            {{ $order->created_at->format('d M Y, H:i') }}
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-muted small">Total Pembayaran</div>
                        <div class="fw-bold text-success fs-5">
                            Rp {{ number_format($order->total_price, 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-muted small mb-1">Status</div>
                        @php
                            $badge = match($order->status) {
                                'pending'  => ['bg' => 'warning',  'icon' => 'hourglass-split', 'text' => 'text-dark'],
                                'diproses' => ['bg' => 'primary',  'icon' => 'gear',             'text' => 'text-white'],
                                'dikirim'  => ['bg' => 'info',     'icon' => 'truck',            'text' => 'text-dark'],
                                'selesai'  => ['bg' => 'success',  'icon' => 'check-circle',     'text' => 'text-white'],
                                default    => ['bg' => 'secondary','icon' => 'question-circle',  'text' => 'text-white'],
                            };
                        @endphp
                        <span class="badge bg-{{ $badge['bg'] }} {{ $badge['text'] }} px-3 py-2">
                            <i class="bi bi-{{ $badge['icon'] }} me-1"></i>
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                    <div class="col-md-3 text-md-end mt-3 mt-md-0">
                        <a href="{{ route('orders.show', $order) }}"
                           class="btn btn-outline-success btn-sm px-3">
                            <i class="bi bi-eye me-1"></i>Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div class="d-flex justify-content-center mt-4">
        {{ $orders->links() }}
    </div>
@endif
@endsection