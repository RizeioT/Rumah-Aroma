@php
    // Versi minimal dipakai halaman error: tidak menyentuh database maupun sesi.
    $minimal = $minimal ?? false;
    if (! $minimal) {
        $footerCategories = \App\Models\Category::orderBy('name')->get(['name', 'slug']);
    }
@endphp
<footer class="site-footer">
    <div class="wrap footer-main {{ $minimal ? 'minimal' : '' }}">
        <div class="footer-brand">
            <a class="logo" href="{{ route('home') }}">Rumah Aroma</a>
            <p>Parfum asli, dipilih per keluarga aroma.</p>
        </div>

        @unless ($minimal)
            <nav class="footer-col" aria-label="Belanja">
                <h3>Belanja</h3>
                <ul>
                    <li><a href="{{ route('shop.index') }}">Semua parfum</a></li>
                    <li><a href="{{ route('cart.index') }}">Keranjang</a></li>
                    @auth
                        @unless (auth()->user()->isAdmin())
                            <li><a href="{{ route('orders.index') }}">Pesanan saya</a></li>
                        @endunless
                    @else
                        <li><a href="{{ route('login') }}">Masuk</a></li>
                        <li><a href="{{ route('register') }}">Daftar</a></li>
                    @endauth
                </ul>
            </nav>

            <nav class="footer-col" aria-label="Keluarga aroma">
                <h3>Keluarga aroma</h3>
                <ul>
                    @foreach ($footerCategories as $c)
                        <li><a href="{{ route('shop.index', ['category' => $c->slug]) }}">{{ $c->name }}</a></li>
                    @endforeach
                </ul>
            </nav>

            <div class="footer-col">
                <h3>Layanan</h3>
                <ul>
                    <li>Pembayaran lewat transfer bank</li>
                    <li>Pesanan diproses setelah pembayaran dikonfirmasi</li>
                    <li><a href="mailto:halo@rumaharoma.test">halo@rumaharoma.test</a></li>
                </ul>
            </div>
        @endunless
    </div>

    <div class="footer-bottom">
        <div class="wrap">
            <span>&copy; {{ now()->year }} Rumah Aroma. Semua hak dilindungi.</span>
        </div>
    </div>
</footer>
