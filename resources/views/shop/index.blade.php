@extends('layouts.app')
@section('title', 'Katalog parfum')

@section('content')
@php
    $maxCount = max(1, (int) $categories->max('products_count'));
    // Pencarian (q) berasal dari navbar, jadi tidak dihitung sebagai filter.
    $filtered = collect(['category', 'gender', 'min', 'max', 'sort'])->contains(fn ($key) => request()->filled($key));
    $search = request()->filled('q') ? request('q') : null;
    // Filter yang tetap dipakai saat botol aroma diklik.
    $keep = collect(request()->only(['q', 'gender', 'min', 'max', 'sort']))->filter(fn ($v) => filled($v))->all();
@endphp

<section class="hero">
    <div>
        <h1>Parfum asli, dipilih per keluarga aroma.</h1>
        <p>Tinggi cairan di tiap botol menunjukkan banyaknya pilihan dalam keluarga aroma itu. Pilih satu untuk mulai menyaring.</p>
    </div>
    <div class="vials" aria-label="Keluarga aroma">
        <a class="vial {{ request('category') ? '' : 'active' }}" href="{{ route('shop.index', $keep) }}" style="--c: var(--ink); --h: 100%">
            <span class="cap"></span>
            <span class="glass"><span class="liquid"></span></span>
            <span class="vial-name">Semua</span>
            <span class="vial-count">{{ $categories->sum('products_count') }}</span>
        </a>
        @foreach ($categories as $c)
            <a class="vial {{ request('category') === $c->slug ? 'active' : '' }}"
               href="{{ route('shop.index', $keep + ['category' => $c->slug]) }}"
               style="--c: {{ $c->color }}; --h: {{ max(18, round($c->products_count / $maxCount * 100)) }}%">
                <span class="cap"></span>
                <span class="glass"><span class="liquid"></span></span>
                <span class="vial-name">{{ $c->name }}</span>
                <span class="vial-count">{{ $c->products_count }}</span>
            </a>
        @endforeach
    </div>
</section>

<form method="GET" action="{{ route('shop.index') }}" class="filters card">
    @if ($search !== null)
        <input type="hidden" name="q" value="{{ $search }}">
    @endif
    @if (request()->filled('category'))
        <input type="hidden" name="category" value="{{ request('category') }}">
    @endif
    <div class="f-gender">
        <label for="gender">Untuk</label>
        <select id="gender" name="gender">
            <option value="">Semua</option>
            @foreach (\App\Models\Product::GENDERS as $key => $label)
                <option value="{{ $key }}" @selected(request('gender') === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="f-sort">
        <label for="sort">Urutkan</label>
        <select id="sort" name="sort">
            <option value="">Terbaru</option>
            <option value="murah" @selected(request('sort') === 'murah')>Harga terendah</option>
            <option value="mahal" @selected(request('sort') === 'mahal')>Harga tertinggi</option>
            <option value="nama" @selected(request('sort') === 'nama')>Nama A-Z</option>
        </select>
    </div>
    <div class="f-min">
        <label for="min">Harga min (Rp)</label>
        <input id="min" type="number" min="0" step="50000" name="min" value="{{ request('min') }}">
    </div>
    <div class="f-max">
        <label for="max">Harga maks (Rp)</label>
        <input id="max" type="number" min="0" step="50000" name="max" value="{{ request('max') }}">
    </div>
    <div class="f-actions">
        @if ($filtered)
            <a class="icon-btn" href="{{ route('shop.index', $search !== null ? ['q' => $search] : []) }}" title="Atur ulang filter" aria-label="Atur ulang filter">
                @include('partials.icon', ['name' => 'x'])
            </a>
        @endif
        <button class="btn" type="submit">
            @include('partials.icon', ['name' => 'search'])
            <span>Terapkan</span>
        </button>
    </div>
</form>

<p class="result-count">
    {{ $products->total() }} parfum
    @if ($search !== null)
        untuk “{{ $search }}”
        &middot; <a href="{{ route('shop.index', request()->except(['q', 'page'])) }}">Hapus pencarian</a>
    @endif
</p>

@if ($products->isEmpty())
    <div class="empty">
        <p>Tidak ada parfum yang cocok dengan filter ini.</p>
        <a class="btn ghost" href="{{ route('shop.index') }}">Hapus filter</a>
    </div>
@else
    <div class="products">
        @foreach ($products as $product)
            @include('partials.product-card', ['product' => $product])
        @endforeach
    </div>
    {{ $products->links('pagination.custom') }}
@endif
@endsection
