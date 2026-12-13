<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    // Hari pada grafik dihitung menurut waktu Jakarta, bukan UTC.
    private const TZ = 'Asia/Jakarta';

    public function index()
    {
        $stats = [
            'products' => Product::count(),
            'orders' => Order::count(),
            'pending' => Order::where('status', 'menunggu_pembayaran')->count(),
            'customers' => User::where('role', 'customer')->count(),
            // Pendapatan dihitung dari pesanan yang tidak dibatalkan.
            'revenue' => (int) Order::where('status', '!=', 'dibatalkan')->sum('total'),
        ];

        $recentOrders = Order::with('user')->latest()->limit(5)->get();
        $lowStock = Product::with('category')->where('stock', '<=', 5)->orderBy('stock')->limit(6)->get();

        $daily = $this->dailyOrders();
        $topSellers = OrderItem::topSellingNames(5);

        return view('admin.dashboard', compact('stats', 'recentOrders', 'lowStock', 'daily', 'topSellers'));
    }

    // Jumlah dan nilai pesanan (tanpa yang dibatalkan) untuk 14 hari terakhir, termasuk hari tanpa pesanan.
    private function dailyOrders(): array
    {
        $from = now(self::TZ)->startOfDay()->subDays(13);

        // Kolom created_at disimpan menurut zona waktu aplikasi, jadi batas bawahnya diubah ke zona itu.
        $perDay = Order::where('status', '!=', 'dibatalkan')
            ->where('created_at', '>=', $from->copy()->setTimezone(config('app.timezone')))
            ->get(['created_at', 'total'])
            ->groupBy(fn ($order) => $order->created_at->copy()->setTimezone(self::TZ)->format('Y-m-d'));

        $daily = [];
        for ($i = 0; $i < 14; $i++) {
            $day = $from->copy()->addDays($i);
            $rows = $perDay->get($day->format('Y-m-d'), collect());

            $daily[] = [
                'label' => $day->format('d/m'),
                'count' => $rows->count(),
                'total' => (int) $rows->sum('total'),
            ];
        }

        return $daily;
    }
}
