@extends('layout')
@section('content')
<h2 class="mb-4">🛒 Keranjang Roti</h2>

@if (empty($items))
    <div class="card-soft p-5 text-center">
        <div style="font-size:4rem">🧺</div>
        <p class="mb-3">Keranjang masih kosong.</p>
        <a href="/" class="btn-babeh text-decoration-none d-inline-block">Pilih Roti Dulu</a>
    </div>
@else
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-soft p-3">
            @foreach ($items as $i)
            <div class="d-flex justify-content-between align-items-center py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                <div>
                    <div class="fw-semibold">{{ $i->name }}</div>
                    <small class="text-muted">{{ $i->qty }} × Rp {{ number_format($i->price, 0, ',', '.') }}</small>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <b>Rp {{ number_format($i->subtotal(), 0, ',', '.') }}</b>
                    <form method="POST" action="/cart/{{ $i->productId }}">@csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger rounded-pill">Hapus</button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-soft p-4">
            <h5 class="mb-3">Ringkasan</h5>
            <div class="d-flex justify-content-between"><span>Subtotal</span><span>Rp {{ number_format($total, 0, ',', '.') }}</span></div>
            <div class="d-flex justify-content-between text-success"><span>Diskon</span><span>- Rp {{ number_format($discount, 0, ',', '.') }}</span></div>
            <hr>
            <div class="d-flex justify-content-between fs-5 fw-bold mb-1">
                <span>Total</span><span>Rp {{ number_format($total - $discount, 0, ',', '.') }}</span>
            </div>
            <small class="text-muted d-block mb-3">Belanja minimal Rp50.000 diskon 10%.</small>

            <form method="POST" action="/checkout">@csrf
    <div class="mb-3 small">Pemesan: <b>{{ auth()->user()->name }}</b></div>
    <label class="form-label small">Tanggal ambil</label>
    <input type="date" name="pickup_date" class="form-control mb-3" min="{{ date('Y-m-d') }}" value="{{ old('pickup_date') }}" required>
    <button class="btn-babeh w-100 py-2">Checkout Sekarang</button>
</form>
        </div>
    </div>
</div>
@endif
@endsection