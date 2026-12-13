<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\OrderItem;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->orderBy('name')->get();

        $newest = Product::with('category')->latest('id')->limit(4)->get();

        // Terlaris: dihitung dari pesanan sungguhan. Produk yang sudah tampil di "Baru ditambahkan"
        // tidak diulang di sini, supaya satu produk tidak muncul dua kali dalam satu halaman.
        $bestSellers = collect();
        $sold = OrderItem::bestSellingProductIds(8);
        if ($sold) {
            $products = Product::with('category')->whereIn('id', array_keys($sold))->get()->keyBy('id');
            $bestSellers = collect(array_keys($sold))
                ->map(fn ($id) => $products->get($id))
                ->filter()
                ->reject(fn ($product) => $newest->contains('id', $product->id))
                ->take(4)
                ->values();
        }

        $stats = [
            'products' => Product::count(),
            'brands' => Product::query()->distinct()->count('brand'),
            'families' => $categories->count(),
        ];

        return view('home', compact('categories', 'newest', 'bestSellers', 'stats'));
    }
}
