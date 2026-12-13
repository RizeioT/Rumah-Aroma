@extends('layouts.app')
@section('title', 'Beranda')

@section('content')
@php $maxCount = max(1, (int) $categories->max('products_count')); @endphp

<section class="home-hero solo">
    <div class="home-hero-copy">
        <h1>Temukan parfum yang cocok dengan harimu.</h1>
        <p>Mulai dari keluarga aroma yang kamu suka, lihat notes di tiap botol, lalu pesan dengan transfer bank. Pesananmu langsung tercatat dan statusnya bisa dipantau.</p>
        <div class="actions">
            <a class="btn" href="{{ route('shop.index') }}">Lihat katalog</a>
            @if ($categories->isNotEmpty())
                <a class="btn ghost" href="#aroma">Pilih per aroma</a>
            @endif
        </div>
        @if ($stats['products'] > 0)
            <p class="home-stats">{{ $stats['products'] }} parfum &middot; {{ $stats['brands'] }} merek &middot; {{ $stats['families'] }} keluarga aroma</p>
        @endif
    </div>
</section>

@if ($newest->isNotEmpty())
    <section class="home-section">
        <div class="section-head">
            <h2>Baru ditambahkan</h2>
            <a class="link-more" href="{{ route('shop.index') }}">Lihat semua</a>
        </div>
        <div class="products">
            @foreach ($newest as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </section>
@endif

@if ($bestSellers->isNotEmpty())
    <section class="home-section">
        <div class="section-head">
            <h2>Terlaris</h2>
            <a class="link-more" href="{{ route('shop.index') }}">Lihat semua</a>
        </div>
        <div class="products">
            @foreach ($bestSellers as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </section>
@endif

@if ($categories->isNotEmpty())
    <section class="home-section" id="aroma">
        <div class="section-head">
            <h2>Jelajahi per keluarga aroma</h2>
        </div>
        <div class="vials vials-start" aria-label="Keluarga aroma">
            @foreach ($categories as $c)
                <a class="vial"
                   href="{{ route('shop.index', ['category' => $c->slug]) }}"
                   style="--c: {{ $c->color }}; --h: {{ max(18, round($c->products_count / $maxCount * 100)) }}%">
                    <span class="cap"></span>
                    <span class="glass"><span class="liquid"></span></span>
                    <span class="vial-name">{{ $c->name }}</span>
                    <span class="vial-count">{{ $c->products_count }}</span>
                </a>
            @endforeach
        </div>
    </section>
@endif

<section class="home-section">
    <div class="section-head">
        <h2>Cara belanja</h2>
    </div>
    <ol class="steps">
        <li class="step">
            <span class="step-icon">@include('partials.icon', ['name' => 'search'])</span>
            <h3>Pilih parfum</h3>
            <p>Cari berdasarkan merek atau notes, atau saring menurut aroma, gender, dan harga.</p>
        </li>
        <li class="step">
            <span class="step-icon">@include('partials.icon', ['name' => 'cart'])</span>
            <h3>Checkout</h3>
            <p>Isi data pengiriman. Pesananmu langsung tercatat dan stoknya diamankan.</p>
        </li>
        <li class="step">
            <span class="step-icon">@include('partials.icon', ['name' => 'check'])</span>
            <h3>Transfer dan pantau</h3>
            <p>Transfer sesuai total pesanan. Admin memprosesnya, dan statusnya bisa kamu lihat di Pesanan saya.</p>
        </li>
    </ol>
</section>
@endsection
