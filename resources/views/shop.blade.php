@extends('layout')
@section('content')
<style>
    .hero { background: linear-gradient(135deg, #7b4a2b, #d9893d); color: #fff; border-radius: 28px; padding: 3rem 2rem; position: relative; overflow: hidden; }
    .hero::after { content: '🥐'; position: absolute; right: 2rem; bottom: -1rem; font-size: 9rem; opacity: .25; }
    .hero h1 { font-size: 2.6rem; }
    .product { transition: .25s; }
    .product:hover { transform: translateY(-6px); box-shadow: 0 14px 30px rgba(59,35,20,.15); }
    .product-icon { height: 130px; display: flex; align-items: center; justify-content: center; font-size: 4.5rem; background: linear-gradient(135deg, #fbe8cf, #f6d3a8); border-radius: 20px 20px 0 0; }
    .price { color: var(--brown); font-weight: 600; font-size: 1.15rem; }
</style>

<section class="hero mb-5 shadow">
    <h1>Roti Segar Babeh</h1>
    <p class="mb-3 col-md-7">Dipanggang setiap pagi dengan bahan pilihan. Pesan sekarang, ambil di hari yang Anda inginkan.</p>
    <a href="#menu" class="btn btn-light rounded-pill px-4 fw-semibold">Lihat Menu ↓</a>
</section>

<h2 id="menu" class="mb-4">Menu Kami</h2>
@if (count($products) === 0)
    <div class="card-soft p-5 text-center">Belum ada roti yang dijual.</div>
@endif
<div class="row g-4">
    @foreach ($products as $p)
    @php
        $n = strtolower($p->name);
        $emoji = str_contains($n, 'donat') ? '🍩'
            : (str_contains($n, 'cokelat') ? '🍫'
            : (str_contains($n, 'keju') ? '🧀'
            : (str_contains($n, 'tawar') ? '🍞'
            : (str_contains($n, 'sobek') ? '🥖' : '🥐'))));
    @endphp
    <div class="col-sm-6 col-lg-4">
        <div class="card-soft product h-100">
            <div class="product-icon">{{ $emoji }}</div>
            <div class="p-4">
                <h5 class="mb-1">{{ $p->name }}</h5>
                <p class="text-muted small mb-3">{{ $p->description }}</p>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="price">Rp {{ number_format($p->price, 0, ',', '.') }}</span>
                    <form method="POST" action="/cart/{{ $p->id }}">@csrf
                        <button class="btn-babeh">+ Pesan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection