<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class OrderItem extends Model
{
    protected $fillable = ['order_id', 'product_id', 'product_name', 'price', 'quantity', 'subtotal'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // [product_id => jumlah terjual], dari yang paling laris. Pesanan yang dibatalkan tidak dihitung.
    public static function bestSellingProductIds(int $limit = 8): array
    {
        return static::query()
            ->select('product_id', DB::raw('SUM(quantity) as sold'))
            ->whereNotNull('product_id')
            ->whereHas('order', fn ($q) => $q->where('status', '!=', 'dibatalkan'))
            ->groupBy('product_id')
            ->orderByDesc('sold')
            ->limit($limit)
            ->get()
            ->pluck('sold', 'product_id')
            ->all();
    }

    // Daftar nama produk terlaris (dari salinan nama di pesanan, jadi produk yang sudah dihapus tetap terhitung).
    public static function topSellingNames(int $limit = 5)
    {
        return static::query()
            ->select('product_name', DB::raw('SUM(quantity) as sold'))
            ->whereHas('order', fn ($q) => $q->where('status', '!=', 'dibatalkan'))
            ->groupBy('product_name')
            ->orderByDesc('sold')
            ->limit($limit)
            ->get();
    }
}
