@extends('layout')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
        <div class="card-soft p-4">
            <h3 class="mb-3">{{ $product->exists ? 'Edit Roti' : 'Tambah Roti' }}</h3>
            <form method="POST" action="{{ $product->exists ? '/admin/products/'.$product->id : '/admin/products' }}">
                @csrf
                @if ($product->exists) @method('PUT') @endif

                <label class="form-label small">Nama roti</label>
                <input name="name" class="form-control mb-3" value="{{ old('name', $product->name) }}" required>

                <label class="form-label small">Deskripsi</label>
                <textarea name="description" rows="3" class="form-control mb-3">{{ old('description', $product->description) }}</textarea>

                <label class="form-label small">Harga (angka saja)</label>
                <input type="number" name="price" min="0" class="form-control mb-4" value="{{ old('price', $product->price) }}" required>

                <div class="d-flex gap-2">
                    <button class="btn-babeh">Simpan</button>
                    <a href="/admin/products" class="btn btn-outline-secondary rounded-pill">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection