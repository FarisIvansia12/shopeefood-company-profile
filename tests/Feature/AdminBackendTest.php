<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Merchant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminBackendTest extends TestCase
{
    use RefreshDatabase;

    private AdminUser $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = AdminUser::create([
            'name' => 'Admin Test',
            'email' => 'admin@example.com',
            'password' => Hash::make('secret-password'),
        ]);
        Storage::fake('public');
    }

    public function test_admin_login_uses_session_and_protects_dashboard_until_logout(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee(route('admin.login'));

        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));

        $this->post(route('admin.login.store'), [
            'email' => 'admin@example.com',
            'password' => 'secret-password',
        ])->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('admin_id', $this->admin->id);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee(route('admin.reports.merchants'));

        $this->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'))
            ->assertSessionMissing('admin_id');
    }

    public function test_admin_can_create_update_and_delete_a_merchant_with_an_uploaded_image(): void
    {
        $session = ['admin_id' => $this->admin->id];
        $response = $this->withSession($session)->post(route('admin.merchants.store'), [
            'name' => 'Kedai Baru',
            'category' => 'Minuman',
            'description' => 'Deskripsi merchant baru untuk pengujian.',
            'address' => 'Jalan Uji No. 1',
            'opening_hours' => '09.00 - 21.00 WIB',
            'price_range' => 'Ekonomis',
            'image' => UploadedFile::fake()->image('merchant.jpg'),
        ]);

        $merchant = Merchant::where('name', 'Kedai Baru')->firstOrFail();
        $this->assertDatabaseHas('merchants', ['slug' => 'kedai-baru']);
        Storage::disk('public')->assertExists($merchant->image);
        $response->assertRedirect(route('admin.merchants.index'));

        $this->withSession($session)->put(route('admin.merchants.update', $merchant), [
            'name' => 'Kedai Diperbarui',
            'category' => 'Kopi',
            'description' => 'Deskripsi merchant yang sudah diperbarui.',
            'address' => 'Jalan Uji No. 2',
            'opening_hours' => '10.00 - 22.00 WIB',
            'price_range' => 'Menengah',
        ])->assertRedirect(route('admin.merchants.index'));
        $this->assertDatabaseHas('merchants', ['id' => $merchant->id, 'slug' => 'kedai-diperbarui']);

        $this->withSession($session)->delete(route('admin.merchants.destroy', $merchant))
            ->assertRedirect(route('admin.merchants.index'));
        $this->assertDatabaseMissing('merchants', ['id' => $merchant->id]);
        Storage::disk('public')->assertMissing($merchant->image);
    }

    public function test_admin_article_crud_publishes_to_public_news_only_after_publish_date(): void
    {
        $session = ['admin_id' => $this->admin->id];
        $this->withSession($session)->post(route('admin.articles.store'), [
            'title' => 'Berita Uji',
            'excerpt' => 'Ringkasan berita untuk pengujian.',
            'content' => str_repeat('Isi artikel berita untuk validasi publik. ', 2),
            'image' => UploadedFile::fake()->image('article.png'),
        ])->assertRedirect(route('admin.articles.index'));

        $article = Article::where('title', 'Berita Uji')->firstOrFail();
        $this->get(route('news.index'))->assertOk()->assertDontSee('Berita Uji');
        Storage::disk('public')->assertExists($article->image);

        $this->withSession($session)->put(route('admin.articles.update', $article), [
            'title' => 'Berita Terbit',
            'excerpt' => 'Ringkasan berita yang sudah diterbitkan.',
            'content' => str_repeat('Isi artikel berita yang sudah diterbitkan. ', 2),
            'published_at' => today()->toDateString(),
        ])->assertRedirect(route('admin.articles.index'));

        $article->refresh();
        $this->get(route('news.show', $article->slug))
            ->assertOk()
            ->assertSee('Berita Terbit')
            ->assertSee('Isi artikel berita yang sudah diterbitkan.');

        $this->withSession($session)->delete(route('admin.articles.destroy', $article))
            ->assertRedirect(route('admin.articles.index'));
        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
        Storage::disk('public')->assertMissing($article->image);
    }

    public function test_company_profile_crud_is_reflected_on_the_public_about_page(): void
    {
        $session = ['admin_id' => $this->admin->id];
        $this->withSession($session)->post(route('admin.company-profiles.store'), [
            'name' => 'Perusahaan Contoh',
            'tagline' => 'Melayani dengan lebih baik',
            'about' => 'Deskripsi perusahaan contoh untuk pengujian.',
            'email' => 'halo@example.com',
            'phone' => '021123456',
            'address' => 'Jakarta',
        ])->assertRedirect(route('admin.company-profiles.index'));

        $profile = CompanyProfile::firstOrFail();
        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Perusahaan Contoh')
            ->assertSee('halo@example.com');

        $this->withSession($session)->put(route('admin.company-profiles.update', $profile), [
            'name' => 'Perusahaan Diperbarui',
            'tagline' => 'Tagline baru',
            'about' => 'Deskripsi perusahaan yang telah diperbarui.',
        ])->assertRedirect(route('admin.company-profiles.index'));
        $this->assertDatabaseHas('company_profiles', ['id' => $profile->id, 'name' => 'Perusahaan Diperbarui']);

        $this->withSession($session)->delete(route('admin.company-profiles.destroy', $profile))
            ->assertRedirect(route('admin.company-profiles.index'));
        $this->assertDatabaseMissing('company_profiles', ['id' => $profile->id]);
    }

    public function test_admin_can_download_a_merchant_pdf_report(): void
    {
        Merchant::create([
            'name' => 'Merchant Laporan',
            'slug' => 'merchant-laporan',
            'category' => 'Makanan',
            'description' => 'Merchant untuk pengujian ekspor laporan PDF.',
            'address' => 'Jalan PDF No. 1',
            'opening_hours' => '09.00 - 21.00 WIB',
            'image' => 'images/merchants/nasi-ayam-goreng.svg',
        ]);

        $this->withSession(['admin_id' => $this->admin->id])
            ->get(route('admin.reports.merchants'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertHeader('content-disposition');
    }
}
