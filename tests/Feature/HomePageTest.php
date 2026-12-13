<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsShop;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase, BuildsShop;

    public function test_home_renders_with_an_empty_database(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Lihat katalog')
            ->assertSee('Cara belanja')
            ->assertDontSee('Pilihan unggulan')
            ->assertDontSee('Baru ditambahkan')
            ->assertDontSee('Terlaris')
            ->assertDontSee('Pilih per aroma');
    }

    public function test_catalog_lives_at_katalog(): void
    {
        $this->assertSame(url('/katalog'), route('shop.index'));

        $this->get('/katalog')->assertOk()->assertSee('Parfum asli');
    }

    public function test_logo_links_to_home_and_navbar_still_links_to_catalog(): void
    {
        $this->get('/')
            ->assertSee('class="logo" href="' . route('home') . '"', false)
            ->assertSee('href="' . route('shop.index') . '"', false);
    }

    public function test_home_shows_catalog_stats_and_the_aroma_families(): void
    {
        $floral = $this->makeCategory('Floral');
        $this->makeProduct(['brand' => 'Zephyr', 'category' => $floral]);
        $this->makeProduct(['brand' => 'Zephyr', 'category' => $floral]);
        $this->makeProduct(['brand' => 'Quartz', 'category' => $floral]);

        $this->get('/')
            ->assertOk()
            ->assertSee('3 parfum')
            ->assertSee('2 merek')
            ->assertSee('1 keluarga aroma')
            ->assertSee('Pilih per aroma')
            ->assertSee('id="aroma"', false)
            ->assertSee(route('shop.index', ['category' => 'floral']), false);
    }

    public function test_hero_has_no_featured_product(): void
    {
        $this->makeProduct();

        $this->get('/')->assertOk()->assertDontSee('Pilihan unggulan');
    }

    public function test_new_arrivals_show_only_the_four_latest_products(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            // Merek01 sengaja habis supaya tidak terpilih sebagai produk unggulan.
            $this->makeProduct(['brand' => sprintf('Merek%02d', $i), 'stock' => $i === 1 ? 0 : 5]);
        }

        $this->get('/')
            ->assertSee('Baru ditambahkan')
            ->assertSee('Merek05')
            ->assertSee('Merek02')
            ->assertDontSee('Merek01');
    }

    public function test_best_sellers_are_hidden_when_nothing_was_sold(): void
    {
        $this->makeProduct();

        $this->get('/')->assertDontSee('Terlaris');
    }

    public function test_best_sellers_are_ranked_by_quantity_sold(): void
    {
        $customer = $this->makeCustomer();
        $products = [];
        for ($i = 1; $i <= 6; $i++) {
            $products[] = $this->makeProduct(['brand' => sprintf('Merek%02d', $i)]);
        }

        // Merek01 dan Merek02 adalah yang paling lama, jadi tidak ikut tampil di "Baru ditambahkan".
        $this->placeOrder($customer, $products[1], 3);
        $this->placeOrder($customer, $products[0], 1);

        $this->get('/')->assertSeeInOrder(['Terlaris', 'Merek02', 'Merek01']);
    }

    public function test_cancelled_orders_do_not_count_as_sales(): void
    {
        $customer = $this->makeCustomer();
        for ($i = 1; $i <= 6; $i++) {
            $products[] = $this->makeProduct(['brand' => sprintf('Merek%02d', $i)]);
        }

        $order = $this->placeOrder($customer, $products[0], 2);
        $order->cancel();

        $this->get('/')->assertDontSee('Terlaris');
    }

    public function test_best_sellers_do_not_repeat_products_already_shown_as_new(): void
    {
        $customer = $this->makeCustomer();
        $product = $this->makeProduct(['brand' => 'Zephyr']);
        $this->placeOrder($customer, $product, 2);

        // Hanya ada satu produk, dan produk itu sudah tampil di "Baru ditambahkan".
        $this->get('/')->assertSee('Baru ditambahkan')->assertDontSee('Terlaris');
    }

    public function test_quick_add_to_cart_works_from_the_home_page(): void
    {
        $product = $this->makeProduct(['stock' => 5]);

        $this->get('/')->assertSee(route('cart.add', $product), false);

        $this->post(route('cart.add', $product), ['qty' => 1])->assertRedirect();
        $this->assertEquals([$product->id => 1], session('cart'));
    }
}
