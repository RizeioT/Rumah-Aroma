<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsShop;
use Tests\TestCase;

class NoteLinksTest extends TestCase
{
    use RefreshDatabase, BuildsShop;

    public function test_each_note_links_to_a_catalog_search(): void
    {
        $product = $this->makeProduct([
            'notes' => 'Top: bergamot, lada | Heart: lavender | Base: white musk, cedar',
        ]);

        $this->get(route('shop.show', $product))
            ->assertOk()
            ->assertSee(route('shop.index', ['q' => 'bergamot']), false)
            ->assertSee(route('shop.index', ['q' => 'lada']), false)
            ->assertSee(route('shop.index', ['q' => 'lavender']), false)
            ->assertSee(route('shop.index', ['q' => 'white musk']), false)
            ->assertSee(route('shop.index', ['q' => 'cedar']), false)
            ->assertSee('class="note-chip"', false);
    }

    public function test_a_note_link_finds_products_that_contain_that_note(): void
    {
        $this->makeProduct(['brand' => 'Zephyr', 'notes' => 'Top: bergamot, lada | Heart: iris | Base: musk']);
        $this->makeProduct(['brand' => 'Quartz', 'notes' => 'Top: lemon | Heart: rose | Base: musk']);

        $this->get(route('shop.index', ['q' => 'lada']))
            ->assertSee('Zephyr')
            ->assertDontSee('Quartz');
    }

    public function test_extra_commas_and_spaces_do_not_create_empty_links(): void
    {
        $product = $this->makeProduct(['notes' => 'Top: bergamot, , lada ,| Heart: iris | Base: musk']);

        $html = $this->get(route('shop.show', $product))->assertOk()->getContent();

        $this->assertStringNotContainsString('?q="', $html);
        $this->assertSame(4, substr_count($html, 'class="note-chip"'));
    }

    public function test_product_without_notes_still_renders(): void
    {
        $product = $this->makeProduct(['notes' => null]);

        $this->get(route('shop.show', $product))
            ->assertOk()
            ->assertDontSee('class="note-chip"', false);
    }

    public function test_note_text_is_escaped(): void
    {
        $product = $this->makeProduct(['notes' => 'Top: <b>nakal</b> | Heart: iris | Base: musk']);

        $this->get(route('shop.show', $product))
            ->assertOk()
            ->assertDontSee('<b>nakal</b>', false)
            ->assertSee('&lt;b&gt;nakal&lt;/b&gt;', false);
    }
}
