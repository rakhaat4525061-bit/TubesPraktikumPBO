@extends('layout')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card-soft p-4 mt-4">
            <div class="text-center mb-3">
                <div style="font-size:3rem">🥐</div>
                <h3>Daftar Akun</h3>
                <p class="text-muted small">Cukup sekali, pesan berikutnya tinggal pilih tanggal ambil</p>
            </div>
            <form method="POST" action="/register">@csrf
                <label class="form-label small">Nama lengkap</label>
                <input name="name" class="form-control mb-3" value="{{ old('name') }}" required>
                <label class="form-label small">Email</label>
                <input type="email" name="email" class="form-control mb-3" value="{{ old('email') }}" required>
                <label class="form-label small">Password (minimal 8 karakter)</label>
                <input type="password" name="password" class="form-control mb-3" required>
                <label class="form-label small">Ulangi password</label>
                <input type="password" name="password_confirmation" class="form-control mb-4" required>
                <button class="btn-babeh w-100 py-2">Daftar</button>
            </form>
            <p class="text-center small mt-3 mb-0">Sudah punya akun? <a href="/login">Masuk</a></p>
        </div>
    </div>
</div>
@endsection