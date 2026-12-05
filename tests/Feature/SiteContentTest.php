<?php

namespace Tests\Feature;

use App\Filament\Pages\SiteContentPage;
use App\Filament\Resources\Faqs\Pages\CreateFaq;
use App\Filament\Resources\Faqs\Pages\ListFaqs;
use App\Models\Faq;
use App\Models\InstagramPost;
use App\Models\SiteContent;
use App\Models\User;
use Database\Seeders\SoulensisCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Livewire\Livewire;
use Tests\TestCase;

class SiteContentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SoulensisCatalogSeeder::class);
        $this->actingAs(User::where('email', 'admin@soulensis.id')->firstOrFail());
    }

    public function test_admin_edits_text_and_marquee_and_storefront_uses_them(): void
    {
        $this->get('/admin/site-content')->assertOk();

        Livewire::test(SiteContentPage::class)
            ->set('data.values.hero__title.id', 'Judul Hero Baru')
            ->set('data.values.hero__title.en', 'New Hero Title')
            ->set('data.marquee', [['id' => 'Frasa Satu', 'en' => 'Phrase One'], ['id' => 'Frasa Dua', 'en' => null]])
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame('Judul Hero Baru', SiteContent::find('hero.title')->value_id);

        $this->get('/')->assertInertia(fn (Assert $page) => $page
            ->where('translations', fn ($t) => $t['hero.title'] === 'Judul Hero Baru')
            ->where('marquee', ['Frasa Satu', 'Frasa Dua']));

        $this->post('/locale', ['locale' => 'en']);
        $this->get('/')->assertInertia(fn (Assert $page) => $page
            ->where('translations', fn ($t) => $t['hero.title'] === 'New Hero Title')
            ->where('marquee', ['Phrase One', 'Frasa Dua']));

        // Clearing a field goes back to the built-in text.
        Livewire::test(SiteContentPage::class)
            ->set('data.values.hero__title.id', '')
            ->set('data.values.hero__title.en', '')
            ->call('save');

        $this->assertNull(SiteContent::find('hero.title'));
    }

    public function test_faqs_come_from_database_and_admin_can_manage_them(): void
    {
        $this->assertSame(4, Faq::count());

        Livewire::test(CreateFaq::class)
            ->fillForm(['question_id' => 'Apakah bisa untuk kacamata anak?', 'answer_id' => 'Bisa, selama frame cukup lebar.', 'is_active' => true])
            ->call('create')
            ->assertHasNoFormErrors();

        $new = Faq::where('question_id', 'Apakah bisa untuk kacamata anak?')->firstOrFail();
        $this->assertSame(5, $new->sort_order);

        Faq::where('sort_order', 1)->update(['is_active' => false]);

        $this->get('/')->assertInertia(fn (Assert $page) => $page
            ->has('faqs', 4)
            ->where('faqs.3.question', 'Apakah bisa untuk kacamata anak?'));

        Livewire::test(ListFaqs::class)->assertCanSeeTableRecords([$new]);
    }

    public function test_instagram_grid_shows_active_posts_in_order(): void
    {
        $this->get('/admin/instagram-posts')->assertOk();
        $this->get('/admin/instagram-posts/create')->assertOk();

        InstagramPost::create(['image' => 'instagram/b.jpg', 'sort_order' => 2]);
        InstagramPost::create(['image' => 'instagram/a.jpg', 'url' => 'https://www.instagram.com/p/abc/', 'sort_order' => 1]);
        InstagramPost::create(['image' => 'instagram/hidden.jpg', 'sort_order' => 3, 'is_active' => false]);

        $this->get('/')->assertInertia(fn (Assert $page) => $page
            ->has('instagramPosts', 2)
            ->where('instagramPosts.0.image', '/storage/instagram/a.jpg')
            ->where('instagramPosts.0.url', 'https://www.instagram.com/p/abc/')
            ->where('translations', fn ($t) => $t['instagram.handle'] === '@soulensis.id'
                && $t['whatsapp.number'] === '+62 851-5604-0676'));
    }
}
