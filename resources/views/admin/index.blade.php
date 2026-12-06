@extends('layout')
@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card-soft p-3 text-center"><div class="text-muted small">Jumlah Roti</div><h3 class="mb-0">{{ count($products) }}</h3></div></div>
    <div class="col-md-4"><div class="card-soft p-3 text-center"><div class="text-muted small">Total Pesanan</div><h3 class="mb-0">{{ count($orders) }}</h3></div></div>
    <div class="col-md-4"><div class="card-soft p-3 text-center"><div class="text-muted small">Pesanan Baru</div><h3 class="mb-0">{{ collect($orders)->filter(fn ($o) => $o->status->value === 'baru')->count() }}</h3></div></div>
</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Kelola Roti</h3>
    <a href="/admin/products/create" class="btn-babeh text-decoration-none">+ Tambah Roti</a>
</div>
<div class="card-soft p-3 mb-5">
    <table class="table align-middle mb-0">
        <thead><tr class="text-muted small"><th>Nama</th><th>Harga</th><th class="text-end">Aksi</th></tr></thead>
        @forelse ($products as $p)
        <tr>
            <td>{{ $p->name }}</td>
            <td>Rp {{ number_format($p->price, 0, ',', '.') }}</td>
            <td class="text-end">
                <div class="d-inline-flex gap-2">
                    <a href="/admin/products/{{ $p->id }}/edit" class="btn btn-sm btn-outline-warning rounded-pill">Edit</a>
                    <form method="POST" action="/admin/products/{{ $p->id }}" onsubmit="return confirm('Hapus roti ini?')">@csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger rounded-pill">Hapus</button>
                    </form>
                </div>
            </td>
        </tr>
        @empty
        <tr><td colspan="3" class="text-center text-muted py-4">Belum ada roti.</td></tr>
        @endforelse
    </table>
</div>

<h3 class="mb-3">Pesanan Masuk</h3>
@forelse ($orders as $o)
    @php
        $color = match ($o->status->value) { 'baru' => 'warning', 'diproses' => 'primary', default => 'success' };
    @endphp
    <div class="card-soft p-3 mb-3">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
            <div>
                <b>{{ $o->customer_name }}</b>
                <span class="badge text-bg-{{ $color }} rounded-pill ms-2">{{ $o->status->label() }}</span>
                <div class="text-muted small">Ambil: {{ \Carbon\Carbon::parse($o->pickup_date)->format('d-m-Y') }}</div>
            </div>
            <div class="text-end">
                <div class="fw-bold">Rp {{ number_format($o->total, 0, ',', '.') }}</div>
                @if ($o->status->next())
                    <form method="POST" action="/admin/orders/{{ $o->id }}/status" class="mt-1">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="{{ $o->status->next()->value }}">
                        <button class="btn btn-sm btn-success rounded-pill">Jadikan {{ $o->status->next()->label() }}</button>
                    </form>
                @endif
            </div>
        </div>
        <ul class="mb-0 mt-2 small">
            @foreach ($o->items as $item)
                <li>{{ $item->product_name }} × {{ $item->qty }}</li>
            @endforeach
        </ul>
    </div>
@empty
    <div class="card-soft p-4 text-center text-muted">Belum ada pesanan.</div>
@endforelse
@endsection