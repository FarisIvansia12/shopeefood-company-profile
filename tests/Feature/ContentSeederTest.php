<?php

namespace Tests\Feature;

use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContentSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_content_seeder_publishes_articles_and_creates_a_company_profile_idempotently(): void
    {
        $this->seed(\Database\Seeders\ContentSeeder::class);
        $this->seed(\Database\Seeders\ContentSeeder::class);

        $this->assertDatabaseCount('articles', 2);
        $this->assertDatabaseCount('company_profiles', 1);

        $article = Article::where('slug', 'isi-piring-lebih-beragam')->firstOrFail();

        $this->assertSame(asset('images/menu/nasi-ayam-goreng.jpg'), $article->image_url);
        $this->get(route('news.index'))
            ->assertOk()
            ->assertSee($article->title);
        $this->get(route('news.show', $article->slug))
            ->assertOk()
            ->assertSee('Healthy diet')
            ->assertSee('who.int');
        $this->get(route('about'))
            ->assertOk()
            ->assertSee('ShopeeFood')
            ->assertSee('keperluan akademik');
    }
}
