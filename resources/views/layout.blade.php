<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Toko Roti Babeh</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --brown: #7b4a2b; --dark: #3b2314; --caramel: #d9893d; --cream: #fdf6ec; --card: #ffffff; }
        body { font-family: 'Poppins', sans-serif; background: var(--cream); color: var(--dark); min-height: 100vh; display: flex; flex-direction: column; }
        main { flex: 1; }
        h1, h2, h3, h4, .brand { font-family: 'Playfair Display', serif; }
        .topbar { background: var(--dark); box-shadow: 0 4px 14px rgba(0,0,0,.15); }
        .brand { color: #fff; font-size: 1.5rem; text-decoration: none; }
        .brand span { color: var(--caramel); }
        .nav-btn { color: #fff; text-decoration: none; padding: .4rem .9rem; border-radius: 50px; font-size: .9rem; transition: .2s; border: 0; background: transparent; }
        .nav-btn:hover { background: rgba(255,255,255,.15); color: #fff; }
        .cart-count { background: var(--caramel); color: #fff; border-radius: 50px; padding: 0 .5rem; font-size: .75rem; margin-left: .25rem; }
        .btn-babeh { background: var(--caramel); color: #fff; border: 0; border-radius: 50px; padding: .5rem 1.4rem; font-weight: 500; transition: .2s; }
        .btn-babeh:hover { background: var(--brown); color: #fff; transform: translateY(-1px); }
        .card-soft { background: var(--card); border: 0; border-radius: 20px; box-shadow: 0 6px 20px rgba(59,35,20,.08); }
        .form-control { border-radius: 12px; padding: .65rem .9rem; border: 1px solid #e6d5c0; }
        .form-control:focus { border-color: var(--caramel); box-shadow: 0 0 0 .2rem rgba(217,137,61,.2); }
        footer { background: var(--dark); color: #cdb9a5; }
    </style>
</head>
<body>
<nav class="topbar py-3 mb-4">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
        <a href="/" class="brand">🍞 Toko Roti <span>Babeh</span></a>
        <div class="d-flex align-items-center gap-1 flex-wrap">
            @auth
                <a class="nav-btn" href="/">Menu</a>
                <a class="nav-btn" href="/cart">🛒 Keranjang
                    @if (count(session('cart', [])) > 0)
                        <span class="cart-count">{{ array_sum(session('cart', [])) }}</span>
                    @endif
                </a>
                @if (auth()->user()->isAdmin())
                    <a class="nav-btn" href="/admin/products">Admin</a>
                @endif
                <span class="text-white-50 small px-2">Halo, {{ auth()->user()->name }}</span>
                <form method="POST" action="/logout" class="d-inline">@csrf
                    <button class="nav-btn">Logout</button>
                </form>
            @else
                <a class="nav-btn" href="/login">Masuk</a>
                <a class="nav-btn" href="/register">Daftar</a>
            @endauth
        </div>
    </div>
</nav>

<main class="container pb-5">
    @if (session('success'))
        <div class="alert alert-success border-0 rounded-4 shadow-sm">✅ {{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger border-0 rounded-4 shadow-sm">⚠️ {{ $errors->first() }}</div>
    @endif
    @yield('content')
</main>

<footer class="py-4 text-center small">
    <div>© {{ date('Y') }} Toko Roti Babeh. Dipanggang segar setiap hari 🥖</div>
</footer>
</body>
</html>