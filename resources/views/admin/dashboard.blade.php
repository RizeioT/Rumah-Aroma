@extends('layouts.app')
@section('title', 'Admin')

@section('content')
@include('partials.admin-nav')
<h1>Ringkasan toko</h1>

<div class="stats">
    <div class="stat"><b>{{ $stats['products'] }}</b><span>Produk</span></div>
    <div class="stat"><b>{{ $stats['orders'] }}</b><span>Pesanan</span></div>
    <div class="stat"><b>{{ $stats['pending'] }}</b><span>Menunggu pembayaran</span></div>
    <div class="stat"><b>{{ $stats['customers'] }}</b><span>Pelanggan</span></div>
    <div class="stat"><b>Rp {{ number_format($stats['revenue'], 0, ',', '.') }}</b><span>Nilai pesanan (tanpa yang dibatalkan)</span></div>
</div>

@php
    $dailyTotal = collect($daily)->sum('count');
    $chartMax = max(1, (int) collect($daily)->max('count'));
    $topMax = max(1, (int) $topSellers->max('sold'));
@endphp

<div class="chart-grid">
    <div class="card">
        <h2>Pesanan 14 hari terakhir</h2>
        @if ($dailyTotal === 0)
            <p class="meta">Belum ada pesanan dalam 14 hari terakhir.</p>
        @else
            <div class="chart-scroll">
                <svg class="chart" viewBox="0 0 600 200" role="img" aria-label="Jumlah pesanan per hari selama 14 hari terakhir">
                    <line x1="0" y1="170" x2="600" y2="170" class="chart-base"/>
                    @foreach ($daily as $i => $d)
                        @php
                            $barH = $d['count'] > 0 ? max(4, (int) round($d['count'] / $chartMax * 140)) : 2;
                            $barX = 12 + $i * 42;
                        @endphp
                        <g>
                            <title>{{ $d['label'] }}: {{ $d['count'] }} pesanan, Rp {{ number_format($d['total'], 0, ',', '.') }}</title>
                            <rect class="chart-bar {{ $d['count'] > 0 ? '' : 'zero' }}" x="{{ $barX }}" y="{{ 170 - $barH }}" width="28" height="{{ $barH }}" rx="4"/>
                            @if ($d['count'] > 0)
                                <text class="chart-val" x="{{ $barX + 14 }}" y="{{ 170 - $barH - 6 }}">{{ $d['count'] }}</text>
                            @endif
                            <text class="chart-axis" x="{{ $barX + 14 }}" y="188">{{ $d['label'] }}</text>
                        </g>
                    @endforeach
                </svg>
            </div>
        @endif
    </div>

    <div class="card">
        <h2>Parfum terlaris</h2>
        @if ($topSellers->isEmpty())
            <p class="meta">Belum ada penjualan.</p>
        @else
            <ul class="hbars">
                @foreach ($topSellers as $row)
                    <li>
                        <div class="hbar-top"><span>{{ $row->product_name }}</span><b>{{ (int) $row->sold }}</b></div>
                        <div class="hbar"><span style="width: {{ round((int) $row->sold / $topMax * 100) }}%"></span></div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>

<div class="grid-2" style="align-items:start">
    <div>
        <div class="toolbar"><h2>Pesanan terbaru</h2><a class="btn ghost small" href="{{ route('admin.orders.index') }}">Semua</a></div>
        @if ($recentOrders->isEmpty())
            <div class="empty">Belum ada pesanan.</div>
        @else
            <div class="table-wrap">
                <table>
                    <tbody>
                        @foreach ($recentOrders as $order)
                            <tr>
                                <td><a href="{{ route('admin.orders.show', $order) }}"><strong>{{ $order->code }}</strong></a><div class="meta">{{ $order->user->name }}</div></td>
                                <td class="num">{{ $order->total_label }}</td>
                                <td><span class="badge badge-{{ $order->status }}">{{ $order->status_label }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
    <div>
        <div class="toolbar"><h2>Stok menipis</h2><a class="btn ghost small" href="{{ route('admin.produk.index') }}">Produk</a></div>
        @if ($lowStock->isEmpty())
            <div class="empty">Semua stok aman.</div>
        @else
            <div class="table-wrap">
                <table>
                    <tbody>
                        @foreach ($lowStock as $product)
                            <tr>
                                <td><a href="{{ route('admin.produk.edit', $product) }}">{{ $product->full_name }}</a></td>
                                <td class="num">{{ $product->stock }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
