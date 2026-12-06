@extends('layout')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-5 col-lg-4">
        <div class="card-soft p-4 mt-4">
            <div class="text-center mb-3">
                <div style="font-size:3rem">🍞</div>
                <h3>Masuk</h3>
                <p class="text-muted small">Masuk untuk mulai memesan roti</p>
            </div>
            <form method="POST" action="/login">@csrf
                <label class="form-label small">Email</label>
                <input type="email" name="email" class="form-control mb-3" value="{{ old('email') }}" required>
                <label class="form-label small">Password</label>
                <input type="password" name="password" class="form-control mb-4" required>
                <button class="btn-babeh w-100 py-2">Masuk</button>
            </form>
            <p class="text-center small mt-3 mb-0">Belum punya akun? <a href="/register">Daftar di sini</a></p>
        </div>
    </div>
</div>
@endsection