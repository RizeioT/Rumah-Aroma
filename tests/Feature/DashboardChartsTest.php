<?php

namespace Tests\Feature;

use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsShop;
use Tests\TestCase;

class DashboardChartsTest extends TestCase
{
    use RefreshDatabase, BuildsShop;

    public function test_dashboard_shows_empty_states_without_orders(): void
    {
        $this->actingAs($this->makeAdmin())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Pesanan 14 hari terakhir')
            ->assertSee('Belum ada pesanan dalam 14 hari terakhir')
            ->assertSee('Parfum terlaris')
            ->assertSee('Belum ada penjualan')
            ->assertDontSee('class="chart"', false);
    }

    public function test_chart_counts_todays_orders_and_ranks_top_sellers(): void
    {
        $customer = $this->makeCustomer();
        $a = $this->makeProduct(['brand' => 'Zephyr', 'name' => 'Alpha', 'price' => 1000000, 'stock' => 9]);
        $b = $this->makeProduct(['brand' => 'Quartz', 'name' => 'Beta', 'price' => 1000000, 'stock' => 9]);
        $this->placeOrder($customer, $a, 3);
        $this->placeOrder($customer, $b, 1);

        $today = now('Asia/Jakarta')->format('d/m');

        $this->actingAs($this->makeAdmin())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('class="chart"', false)
            ->assertSee($today . ': 2 pesanan, Rp 4.000.000')
            ->assertDontSee('Belum ada pesanan dalam 14 hari terakhir')
            ->assertSeeInOrder(['Zephyr Alpha 100 ml', 'Quartz Beta 100 ml']);
    }

    public function test_an_order_from_three_days_ago_lands_on_that_day(): void
    {
        $order = $this->placeOrder($this->makeCustomer(), $this->makeProduct(['price' => 500000]), 1);
        Order::whereKey($order->id)->update(['created_at' => now()->subDays(3)]);

        $label = now('Asia/Jakarta')->subDays(3)->format('d/m');

        $this->actingAs($this->makeAdmin())
            ->get(route('admin.dashboard'))
            ->assertSee($label . ': 1 pesanan, Rp 500.000');
    }

    public function test_orders_older_than_fourteen_days_are_left_out_of_the_chart(): void
    {
        $order = $this->placeOrder($this->makeCustomer(), $this->makeProduct(), 1);
        Order::whereKey($order->id)->update(['created_at' => now()->subDays(20)]);

        $this->actingAs($this->makeAdmin())
            ->get(route('admin.dashboard'))
            ->assertSee('Belum ada pesanan dalam 14 hari terakhir')
            ->assertDontSee('class="chart"', false);
    }

    public function test_cancelled_orders_are_left_out_of_both_charts(): void
    {
        $order = $this->placeOrder($this->makeCustomer(), $this->makeProduct(), 2);
        $order->cancel();

        $this->actingAs($this->makeAdmin())
            ->get(route('admin.dashboard'))
            ->assertSee('Belum ada pesanan dalam 14 hari terakhir')
            ->assertSee('Belum ada penjualan');
    }

    public function test_top_sellers_keep_counting_products_that_were_deleted(): void
    {
        $product = $this->makeProduct(['brand' => 'Zephyr', 'name' => 'Alpha']);
        $this->placeOrder($this->makeCustomer(), $product, 2);
        $product->delete();

        $this->actingAs($this->makeAdmin())
            ->get(route('admin.dashboard'))
            ->assertSee('Zephyr Alpha 100 ml');
    }

    public function test_customers_cannot_open_the_dashboard(): void
    {
        $this->actingAs($this->makeCustomer())->get(route('admin.dashboard'))->assertForbidden();
    }
}
