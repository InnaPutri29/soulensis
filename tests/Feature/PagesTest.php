<?php

namespace Tests\Feature;

use App\Filament\Resources\Pages\Pages\CreatePage;
use App\Models\Page;
use App\Models\User;
use Database\Seeders\SoulensisCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Livewire\Livewire;
use Tests\TestCase;

class PagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_policy_pages_exist_render_markdown_and_are_linked_in_footer(): void
    {
        $this->assertSame(['syarat-ketentuan', 'kebijakan-privasi', 'pengembalian', 'kontak'], Page::orderBy('sort_order')->pluck('slug')->all());

        $this->get('/halaman/pengembalian')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Pages/Show')
            ->where('page.title', 'Pengembalian & Penukaran')
            ->where('page.html', fn ($html) => str_contains($html, '<h2>') && str_contains($html, '<strong>3 hari</strong>'))
            ->has('footerPages', 4)
            ->where('footerPages.0.title', 'Syarat & Ketentuan'));

        $this->post('/locale', ['locale' => 'en']);
        $this->get('/halaman/kebijakan-privasi')->assertInertia(fn (Assert $page) => $page
            ->where('page.title', 'Privacy Policy')
            ->where('footerPages.1.title', 'Privacy Policy'));

        Page::where('slug', 'kontak')->update(['is_active' => false]);
        $this->get('/halaman/kontak')->assertNotFound();
        $this->get('/halaman/tidak-ada')->assertNotFound();
    }

    public function test_raw_html_in_markdown_is_stripped(): void
    {
        $page = Page::create(['slug' => 'uji', 'title_id' => 'Uji', 'body_id' => "Halo <script>alert(1)</script> [x](javascript:alert(1))"]);

        $this->assertStringNotContainsString('<script', $page->bodyHtml('id'));
        $this->assertStringNotContainsString('javascript:', $page->bodyHtml('id'));
    }

    public function test_admin_can_create_a_page(): void
    {
        $this->seed(SoulensisCatalogSeeder::class);
        $this->actingAs(User::where('email', 'admin@soulensis.id')->firstOrFail());

        $this->get('/admin/pages')->assertOk();

        Livewire::test(CreatePage::class)
            ->fillForm(['slug' => 'Cara Ukur Mata', 'title_id' => 'Cara Ukur Mata', 'body_id' => '## Langkah', 'is_active' => true])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertSame(5, Page::where('slug', 'cara-ukur-mata')->value('sort_order'));
        $this->get('/halaman/cara-ukur-mata')->assertOk();
    }
}
