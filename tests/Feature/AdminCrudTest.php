<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, mixed>
     */
    private function adminSession(): array
    {
        $admin = User::factory()->create();

        return [
            'admin_user_id' => $admin->id,
            'admin_user_name' => $admin->name,
            'admin_user_email' => $admin->email,
        ];
    }

    public function test_admin_can_crud_menus_with_image_upload_and_validation(): void
    {
        Storage::fake('public');
        $session = $this->adminSession();

        $this->withSession($session)
            ->post(route('admin.menus.store'), [])
            ->assertSessionHasErrors(['name', 'category', 'description', 'price', 'serving', 'image']);

        $file = UploadedFile::fake()->image('espresso.jpg');

        $this->withSession($session)
            ->post(route('admin.menus.store'), [
                'name' => 'Espresso Double',
                'category' => 'Kopi',
                'description' => 'Espresso pekat dengan crema tebal.',
                'price' => 20000,
                'serving' => 'Hot',
                'image' => $file,
                'is_best_seller' => '1',
            ])
            ->assertRedirect(route('admin.menus.index'));

        $menu = Menu::where('name', 'Espresso Double')->firstOrFail();
        $this->assertTrue($menu->is_best_seller);
        Storage::disk('public')->assertExists($menu->image);

        $newFile = UploadedFile::fake()->image('espresso-new.png');
        $oldImage = $menu->image;

        $this->withSession($session)
            ->put(route('admin.menus.update', $menu), [
                'name' => 'Espresso Single',
                'category' => 'Kopi',
                'description' => 'Espresso klasik.',
                'price' => 17000,
                'serving' => 'Hot',
                'image' => $newFile,
            ])
            ->assertRedirect(route('admin.menus.index'));

        $menu->refresh();
        $this->assertSame('Espresso Single', $menu->name);
        $this->assertFalse($menu->is_best_seller);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($menu->image);

        $currentImage = $menu->image;
        $this->withSession($session)
            ->delete(route('admin.menus.destroy', $menu))
            ->assertRedirect(route('admin.menus.index'));

        $this->assertDatabaseMissing('menus', ['id' => $menu->id]);
        Storage::disk('public')->assertMissing($currentImage);
    }

    public function test_admin_can_crud_articles_with_validation(): void
    {
        Storage::fake('public');
        $session = $this->adminSession();

        $this->withSession($session)
            ->post(route('admin.articles.store'), [])
            ->assertSessionHasErrors(['title', 'category', 'content']);

        $this->withSession($session)
            ->post(route('admin.articles.store'), [
                'title' => 'Tips Menyeduh Kopi',
                'category' => 'Edukasi',
                'content' => 'Gunakan air bersuhu 92 derajat.',
                'image' => UploadedFile::fake()->image('article.jpg'),
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.articles.index'));

        $article = Article::where('slug', 'tips-menyeduh-kopi')->firstOrFail();
        Storage::disk('public')->assertExists($article->image);

        $this->withSession($session)
            ->put(route('admin.articles.update', $article), [
                'title' => 'Tips Menyeduh Kopi Baru',
                'slug' => 'tips-menyeduh-kopi',
                'category' => 'Edukasi',
                'content' => 'Konten diperbarui.',
            ])
            ->assertRedirect(route('admin.articles.index'));

        $article->refresh();
        $this->assertSame('Tips Menyeduh Kopi Baru', $article->title);
        $this->assertFalse($article->is_published);

        $this->withSession($session)
            ->delete(route('admin.articles.destroy', $article))
            ->assertRedirect(route('admin.articles.index'));

        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
    }

    public function test_admin_can_crud_company_profiles_with_validation(): void
    {
        Storage::fake('public');
        $session = $this->adminSession();

        $this->withSession($session)
            ->post(route('admin.company-profiles.store'), [])
            ->assertSessionHasErrors([
                'company_name',
                'tagline',
                'about_story',
                'vision',
                'mission',
                'opening_hours_weekday',
                'opening_hours_weekend',
                'address',
                'phone',
                'email',
            ]);

        $this->withSession($session)
            ->post(route('admin.company-profiles.store'), [
                'company_name' => 'Ruang Seduh Cabang',
                'tagline' => 'Kopi hangat setiap hari.',
                'about_story' => 'Cerita cabang baru.',
                'vision' => 'Menjadi kedai terbaik.',
                'mission' => "Kualitas\nPelayanan",
                'opening_hours_weekday' => '08.00 - 22.00',
                'opening_hours_weekend' => '09.00 - 23.00',
                'address' => 'Jl. Kopi No. 1',
                'phone' => '0811111111',
                'email' => 'cabang@ruangseduh.test',
                'instagram' => '@ruangseduh.id',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.company-profiles.index'));

        $profile = CompanyProfile::where('company_name', 'Ruang Seduh Cabang')->firstOrFail();

        $this->withSession($session)
            ->put(route('admin.company-profiles.update', $profile), [
                'company_name' => 'Ruang Seduh Utama',
                'tagline' => 'Kopi hangat.',
                'about_story' => 'Cerita utama.',
                'vision' => 'Visi baru.',
                'mission' => 'Misi baru',
                'opening_hours_weekday' => '08.00 - 22.00',
                'opening_hours_weekend' => '09.00 - 23.00',
                'address' => 'Jl. Kopi No. 2',
                'phone' => '0822222222',
                'email' => 'utama@ruangseduh.test',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.company-profiles.index'));

        $this->assertDatabaseHas('company_profiles', [
            'id' => $profile->id,
            'company_name' => 'Ruang Seduh Utama',
        ]);

        $this->withSession($session)
            ->delete(route('admin.company-profiles.destroy', $profile))
            ->assertRedirect(route('admin.company-profiles.index'));

        $this->assertDatabaseMissing('company_profiles', ['id' => $profile->id]);
    }

    public function test_admin_can_crud_galleries_with_image_upload_and_validation(): void
    {
        Storage::fake('public');
        $session = $this->adminSession();

        $this->withSession($session)
            ->post(route('admin.galleries.store'), [])
            ->assertSessionHasErrors(['title', 'category', 'image']);

        $this->withSession($session)
            ->post(route('admin.galleries.store'), [
                'title' => 'Suasana Pagi',
                'category' => 'Suasana',
                'description' => 'Sinar matahari pagi.',
                'image' => UploadedFile::fake()->image('galeri.jpg'),
                'is_featured' => '1',
            ])
            ->assertRedirect(route('admin.galleries.index'));

        $gallery = Gallery::where('title', 'Suasana Pagi')->firstOrFail();
        Storage::disk('public')->assertExists($gallery->image);

        $this->withSession($session)
            ->put(route('admin.galleries.update', $gallery), [
                'title' => 'Suasana Sore',
                'category' => 'Suasana',
                'description' => 'Hangat saat senja.',
            ])
            ->assertRedirect(route('admin.galleries.index'));

        $gallery->refresh();
        $this->assertSame('Suasana Sore', $gallery->title);
        $this->assertFalse($gallery->is_featured);

        $imagePath = $gallery->image;
        $this->withSession($session)
            ->delete(route('admin.galleries.destroy', $gallery))
            ->assertRedirect(route('admin.galleries.index'));

        $this->assertDatabaseMissing('galleries', ['id' => $gallery->id]);
        Storage::disk('public')->assertMissing($imagePath);
    }
}
