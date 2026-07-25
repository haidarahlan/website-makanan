@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<h4 class="fw-bold mb-4">
    <i class="bi bi-bag-check text-success me-2"></i>Checkout
</h4>

<div class="row g-4">
    {{-- Form Pengiriman --}}
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-truck text-success me-2"></i>Informasi Pengiriman
                </h6>
            </div>
            <div class="card-body p-4">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form method="POST" action="{{ route('checkout.store') }}" id="checkoutForm">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Penerima</label>
                        <input type="text" class="form-control bg-light"
                               value="{{ $user->name }}" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Alamat Pengiriman <span class="text-danger">*</span>
                        </label>
                        <textarea name="address" rows="3"
                                  class="form-control @error('address') is-invalid @enderror"
                                  placeholder="Masukkan alamat lengkap: Jl. nama jalan, No. rumah, RT/RW, Kelurahan, Kecamatan, Kota, Kode Pos">{{ old('address', $user->address) }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            Nomor Telepon <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-telephone"></i>
                            </span>
                            <input type="text" name="phone"
                                   class="form-control @error('phone') is-invalid @enderror"
                                   value="{{ old('phone', $user->phone) }}"
                                   placeholder="08xxxxxxxxxx">
                        </div>
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- Metode Pembayaran --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Metode Pembayaran</label>
                        <div class="card border border-success bg-success bg-opacity-10">
                            <div class="card-body p-3 d-flex align-items-center gap-3">
                                <i class="bi bi-cash-coin text-success fs-4"></i>
                                <div>
                                    <div class="fw-semibold text-success">Payment on Delivery (COD)</div>
                                    <small class="text-muted">
                                        Bayar tunai saat barang tiba di lokasi kamu
                                    </small>
                                </div>
                                <i class="bi bi-check-circle-fill text-success ms-auto"></i>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success w-100 py-2 fw-semibold"
                            id="btnSubmit">
                        <i class="bi bi-bag-check me-2"></i>Buat Pesanan Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>
    {{-- Ringkasan Pesanan --}}
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-receipt text-success me-2"></i>
                    Ringkasan Pesanan ({{ count($cart) }} item)
                </h6>
            </div>
            <div class="card-body p-0">
                @foreach($cart as $id => $item)
                <div class="d-flex align-items-center gap-3 p-3
                            {{ !$loop->last ? 'border-bottom' : '' }}">
                    @if($item['image'])
                        <img src="{{ asset('storage/' . $item['image']) }}"
                             class="rounded" width="50" height="50"
                             style="object-fit:cover; flex-shrink:0;"
                             onerror="this.src='https://via.placeholder.com/50?text=?'">
                    @else
                        <div class="bg-light rounded d-flex align-items-center
                                    justify-content-center flex-shrink-0"
                             style="width:50px;height:50px;">
                            <i class="bi bi-image text-muted"></i>
                        </div>
                    @endif
                    <div class="flex-grow-1">
                        <div class="fw-semibold small">{{ $item['name'] }}</div>
                        <div class="text-muted small">
                            {{ $item['qty'] }} x
                            Rp {{ number_format($item['price'], 0, ',', '.') }}
                        </div>
                    </div>
                    <div class="fw-bold small">
                        Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}
                    </div>
                </div>
                @endforeach
            </div>
            <div class="card-footer bg-white p-3">
                <div class="d-flex justify-content-between text-muted small mb-1">
                    <span>Subtotal</span>
                    <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between text-muted small mb-2">
                    <span>Ongkos Kirim</span>
                    <span class="text-success">Gratis</span>
                </div>
                <hr class="my-2">
                <div class="d-flex justify-content-between fw-bold fs-5">
                    <span>Total</span>
                    <span class="text-success">
                        Rp {{ number_format($total, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>
        <a href="/cart" class="btn btn-outline-secondary w-100 mt-2">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Keranjang
        </a>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('checkoutForm').addEventListener('submit', function() {
    const btn = document.getElementById('btnSubmit');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';
});
</script>
@endpush