<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Menu;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_existing_and_new_public_pages_render_successfully(): void
    {
        $profile = CompanyProfile::factory()->create([
            'company_name' => 'Ruang Seduh',
            'is_active' => true,
        ]);

        $menu = Menu::factory()->create([
            'name' => 'Kopi Susu Gula Aren',
            'category' => 'Kopi',
            'is_best_seller' => true,
        ]);

        $publishedArticle = Article::factory()->create([
            'title' => 'Cerita Seduh Pagi',
            'slug' => 'cerita-seduh-pagi',
            'is_published' => true,
        ]);

        $draftArticle = Article::factory()->create([
            'title' => 'Draft Rahasia',
            'slug' => 'draft-rahasia',
            'is_published' => false,
        ]);

        $gallery = Gallery::factory()->create([
            'title' => 'Sudut Kedai',
            'is_featured' => true,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee($profile->company_name)
            ->assertSee($menu->name)
            ->assertSee($publishedArticle->title)
            ->assertSee($gallery->title);

        $this->get(route('about'))
            ->assertOk()
            ->assertSee($profile->vision);

        $this->get(route('menu'))
            ->assertOk()
            ->assertSee($menu->name);

        $this->get(route('contact'))
            ->assertOk()
            ->assertSee($profile->phone);

        $this->get(route('articles.index'))
            ->assertOk()
            ->assertSee($publishedArticle->title)
            ->assertDontSee($draftArticle->title);

        $this->get(route('articles.show', $publishedArticle->slug))
            ->assertOk()
            ->assertSee($publishedArticle->title);

        $this->get(route('articles.show', $draftArticle->slug))
            ->assertNotFound();

        $this->get(route('galleries.index'))
            ->assertOk()
            ->assertSee($gallery->title);
    }
}
