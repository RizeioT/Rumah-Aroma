@php $cartCount = \App\Support\Cart::count(); @endphp
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Rumah Aroma') | Rumah Aroma</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:opsz,wght@6..96,500;6..96,700&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/nav.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
</head>
<body>
<header class="site-header">
    <div class="wrap">
        <button type="button" class="nav-toggle" aria-label="Buka menu" onclick="document.getElementById('side-nav').showModal()">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>

        <a class="logo" href="{{ route('home') }}">Rumah Aroma</a>

        <nav class="nav-main" aria-label="Menu utama">
            <a class="nav-link {{ request()->routeIs('shop.*') ? 'active' : '' }}" href="{{ route('shop.index') }}">Katalog</a>
        </nav>

        <form class="nav-search" method="GET" action="{{ route('shop.index') }}" role="search">
            <div class="input-icon">
                @include('partials.icon', ['name' => 'search'])
                <input type="search" name="q" value="{{ request()->routeIs('shop.index') ? request('q') : '' }}" placeholder="Cari parfum atau merek" aria-label="Cari parfum">
            </div>
        </form>

        <nav class="nav-actions" aria-label="Keranjang dan akun">
            <a class="icon-btn {{ request()->routeIs('cart.*') ? 'active' : '' }}" href="{{ route('cart.index') }}" title="Keranjang" aria-label="Keranjang, {{ $cartCount }} item">
                @include('partials.icon', ['name' => 'cart'])
                @if ($cartCount > 0)<span class="dot-count">{{ $cartCount }}</span>@endif
            </a>

            @auth
                <details class="account">
                    <summary aria-label="Menu akun {{ auth()->user()->name }}">
                        <span class="avatar">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 1)) }}</span>
                        <span class="account-name">{{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}</span>
                        <svg class="chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                    </summary>
                    <div class="account-menu">
                        <div class="account-head">
                            <strong>{{ auth()->user()->name }}</strong>
                            <span>{{ auth()->user()->email }}</span>
                        </div>
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}">@include('partials.icon', ['name' => 'shield']) <span>Panel admin</span></a>
                        @endif
                        @unless (auth()->user()->isAdmin())
                            <a href="{{ route('orders.index') }}">@include('partials.icon', ['name' => 'package']) <span>Pesanan saya</span></a>
                        @endunless
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit">@include('partials.icon', ['name' => 'log-out']) <span>Keluar</span></button>
                        </form>
                    </div>
                </details>
            @else
                <a class="nav-login" href="{{ route('login') }}">Masuk</a>
                <a class="btn small" href="{{ route('register') }}">Daftar</a>
            @endauth
        </nav>
    </div>
</header>

{{-- Menu samping untuk layar HP. Klik area gelap, tombol x, atau Escape untuk menutup. --}}
<dialog id="side-nav" class="side-nav" aria-label="Menu" onclick="if (event.target === this) this.close()">
    <div class="side-body">
        <div class="side-head">
            <strong>Rumah Aroma</strong>
            <button type="button" aria-label="Tutup menu" onclick="this.closest('dialog').close()">@include('partials.icon', ['name' => 'x'])</button>
        </div>
        @auth
            <p class="side-user">{{ auth()->user()->name }}<span>{{ auth()->user()->email }}</span></p>
        @endauth

        <a href="{{ route('home') }}">Beranda</a>
        <a href="{{ route('shop.index') }}">Katalog</a>
        <a href="{{ route('cart.index') }}">Keranjang ({{ $cartCount }})</a>

        @auth
            @if (auth()->user()->isAdmin())
                <p class="side-title">Panel admin</p>
                <a href="{{ route('admin.dashboard') }}">Ringkasan</a>
                <a href="{{ route('admin.produk.index') }}">Kelola produk</a>
                <a href="{{ route('admin.kategori.index') }}">Kategori</a>
                <a href="{{ route('admin.orders.index') }}">Kelola pesanan</a>
            @else
                <a href="{{ route('orders.index') }}">Pesanan saya</a>
            @endif
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Keluar</button>
            </form>
        @else
            <a href="{{ route('login') }}">Masuk</a>
            <a href="{{ route('register') }}">Daftar</a>
        @endauth
    </div>
</dialog>

<main>
    <div class="wrap">
        @if ($errors->any())
            <div class="flash err" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>
</main>

@if (session('status'))
    <div class="toast" role="status">{{ session('status') }}</div>
@endif

@include('partials.footer')

<script>
    // Menu akun menutup kalau pengguna mengklik di luarnya atau menekan Escape.
    document.addEventListener('click', function (e) {
        document.querySelectorAll('details.account[open]').forEach(function (d) {
            if (!d.contains(e.target)) { d.removeAttribute('open'); }
        });
    });
    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape') { return; }
        document.querySelectorAll('details.account[open]').forEach(function (d) {
            d.removeAttribute('open');
            d.querySelector('summary').focus();
        });
    });
</script>
</body>
</html>
