<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsShop;
use Tests\TestCase;

class CatalogSearchTest extends TestCase
{
    use RefreshDatabase, BuildsShop;

    public function test_catalog_has_a_single_search_box(): void
    {
        $html = $this->get(route('shop.index'))->assertOk()->getContent();

        $this->assertSame(1, substr_count($html, 'type="search"'));
        $this->assertStringNotContainsString('Merek, nama, atau notes', $html);
    }

    public function test_active_search_is_carried_into_the_filter_form(): void
    {
        $this->get(route('shop.index', ['q' => 'Zephyr']))
            ->assertSee('type="hidden" name="q" value="Zephyr"', false);

        $this->get(route('shop.index'))->assertDontSee('type="hidden" name="q"', false);
    }

    public function test_search_and_filter_combine(): void
    {
        $this->makeProduct(['brand' => 'Zephyr', 'name' => 'Alpha', 'gender' => 'pria']);
        $this->makeProduct(['brand' => 'Zephyr', 'name' => 'Beta', 'gender' => 'wanita']);

        $this->get(route('shop.index', ['q' => 'Zephyr', 'gender' => 'wanita']))
            ->assertSee('Beta')
            ->assertDontSee('Alpha');
    }

    public function test_result_line_shows_the_search_and_a_link_to_clear_it(): void
    {
        $this->makeProduct(['brand' => 'Zephyr']);

        $this->get(route('shop.index', ['q' => 'Zephyr', 'category' => 'fresh']))
            ->assertSee('untuk “Zephyr”')
            ->assertSee('Hapus pencarian')
            ->assertSee(route('shop.index', ['category' => 'fresh']), false);
    }

    public function test_result_line_has_no_clear_link_without_a_search(): void
    {
        $this->makeProduct();

        $this->get(route('shop.index'))->assertDontSee('Hapus pencarian');
    }

    public function test_reset_button_appears_only_with_filters_and_keeps_the_search(): void
    {
        $this->makeProduct(['brand' => 'Zephyr']);

        $this->get(route('shop.index', ['q' => 'Zephyr']))->assertDontSee('Atur ulang filter');

        $this->get(route('shop.index', ['q' => 'Zephyr', 'gender' => 'pria']))
            ->assertSee('Atur ulang filter')
            ->assertSee('href="' . route('shop.index', ['q' => 'Zephyr']) . '"', false);
    }

    public function test_empty_filter_values_do_not_count_as_active_filters(): void
    {
        $this->makeProduct();

        // Form yang dikirim tanpa isian menghasilkan parameter kosong; itu bukan filter aktif.
        $this->get(route('shop.index', ['category' => '', 'gender' => '', 'min' => '', 'max' => '', 'sort' => '']))
            ->assertOk()
            ->assertDontSee('Atur ulang filter');
    }
}
