<?php

namespace Tests\Feature;

use App\Models\Merchant;
use App\Models\MerchantMenuItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MerchantPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_keeps_navigation_and_footer_without_page_navigation_buttons_or_removed_sections(): void
    {
        $this->seed();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Tiga peran utama')
            ->assertSee(route('merchants.index'), false)
            ->assertSee('site-footer', false)
            ->assertDontSee('Jelajahi merchant')
            ->assertDontSee('Kenali layanannya')
            ->assertDontSee('Merchant pilihan')
            ->assertDontSee('Yang dapat dilakukan lewat ShopeeFood')
            ->assertDontSee('Lihat semua layanan')
            ->assertDontSee('Baca selengkapnya');
    }

    public function test_merchant_list_includes_mie_gacoan(): void
    {
        $this->seed();

        $this->get('/merchant')
            ->assertOk()
            ->assertSee('Mie Gacoan')
            ->assertSee('Data simulasi')
            ->assertDontSee('contoh')
            ->assertSee('Alamat berbeda menurut cabang')
            ->assertSee(route('merchants.show', 'mie-gacoan'), false);
    }

    public function test_merchant_detail_shows_its_description_and_seeded_menu_prices(): void
    {
        $this->seed();

        $this->get(route('merchants.show', 'mie-gacoan'))
            ->assertOk()
            ->assertSee('Tentang merchant')
            ->assertSee('Jaringan restoran dengan menu mi pedas dan dimsum.')
            ->assertSee('Mie Pedas')
            ->assertSee('data simulasi')
            ->assertDontSee('contoh')
            ->assertSee('Rp15.000')
            ->assertSee('bukan harga resmi');
    }

    public function test_seeded_menu_images_are_local_and_shown_on_merchant_details(): void
    {
        $this->seed();

        $menuItems = MerchantMenuItem::all();
        $this->assertCount(26, $menuItems);

        foreach ($menuItems as $menuItem) {
            $this->assertNotEmpty($menuItem->image);
            $this->assertStringStartsWith('images/menu/', $menuItem->image);
            $this->assertFileExists(public_path($menuItem->image));
        }

        $this->get(route('merchants.show', 'mie-gacoan'))
            ->assertOk()
            ->assertSee('class="menu-item-image"', false)
            ->assertSee('src="'.asset('images/menu/mie-pedas.jpg').'"', false);
    }

    public function test_unknown_merchant_detail_returns_not_found(): void
    {
        $this->get(route('merchants.show', 'merchant-tidak-ada'))
            ->assertNotFound();
    }

    public function test_seeding_merchant_menus_is_idempotent(): void
    {
        $this->seed();
        $this->seed();

        $this->assertDatabaseCount('merchant_menu_items', 26);
    }

    public function test_search_filters_merchants_by_name_and_preserves_query(): void
    {
        Merchant::create([
            'name' => 'Mie Gacoan',
            'slug' => 'mie-gacoan',
            'category' => 'Mie & Dimsum',
            'description' => 'Restoran mi pedas dan dimsum.',
            'address' => 'Alamat berbeda menurut cabang.',
            'opening_hours' => 'Berbeda menurut cabang.',
            'image' => 'images/merchants/mie-kuah.svg',
        ]);
        Merchant::create([
            'name' => 'Burger Sudut Kota',
            'slug' => 'burger-sudut-kota',
            'category' => 'Cepat Saji',
            'description' => 'Burger dengan keju.',
            'address' => 'Jl. Kuliner Utama No. 9, Kota Simulasi',
            'opening_hours' => '10.00 - 23.00 WIB',
            'image' => 'images/merchants/burger.svg',
        ]);

        $this->get('/merchant?q=Gacoan')
            ->assertOk()
            ->assertSee('Mie Gacoan')
            ->assertDontSee('Burger Sudut Kota')
            ->assertSee('value="Gacoan"', false)
            ->assertSee('1 merchant ditemukan');
    }

    public function test_search_matches_merchant_categories_and_descriptions(): void
    {
        $this->seed();

        $this->get('/merchant?q=Western')
            ->assertOk()
            ->assertSee('Pizza Potong Hangat')
            ->assertDontSee('alt="Mie Gacoan"', false);

        $this->get('/merchant?q=daun basil')
            ->assertOk()
            ->assertSee('Pizza Potong Hangat')
            ->assertDontSee('alt="Mie Gacoan"', false);
    }

    public function test_search_shows_a_helpful_empty_state_for_no_matches(): void
    {
        $this->get('/merchant?q=tidak-ada')
            ->assertOk()
            ->assertSee('Merchant tidak ditemukan')
            ->assertSee('Coba kata kunci lain');
    }
}
