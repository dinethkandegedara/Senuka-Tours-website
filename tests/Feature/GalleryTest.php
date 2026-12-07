<?php

namespace Tests\Feature;

use App\Models\GalleryCategory;
use App\Models\GalleryImage;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GalleryTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(string $role = 'admin', array $permissions = []): User
    {
        Permission::firstOrCreate(['slug' => 'manage_gallery'], ['name' => 'Gallery Management']);
        Permission::firstOrCreate(['slug' => 'manage_blog'], ['name' => 'Blog Management']);

        $user = User::create([
            'name' => ucfirst($role) . ' Admin',
            'email' => uniqid($role . '_') . '@senukatours.com',
            'password' => Hash::make('AdminPassword123!'),
            'role' => $role,
            'status' => 'active',
        ]);

        if ($role !== 'super_admin' && !empty($permissions)) {
            $user->syncPermissionSlugs($permissions);
        }

        return $user;
    }

    public function test_public_gallery_renders_seo_seeded_categories_and_empty_state(): void
    {
        $this->assertGreaterThanOrEqual(6, GalleryCategory::active()->count());

        $this->get('/gallery')
            ->assertStatus(200)
            ->assertSee('<title>Sri Lanka Travel Gallery | Senuka Tours</title>', false)
            ->assertSee('Moments Across Sri Lanka')
            ->assertSee('Nature & Landscapes')
            ->assertSee('Beaches')
            ->assertSee('Wildlife & Safari')
            ->assertSee('Our Sri Lanka Gallery Is Growing')
            ->assertSee('Your Next Sri Lankan Adventure Starts Here');
    }

    public function test_admin_gallery_permissions_multi_upload_validation_public_filtering_load_more_and_cleanup(): void
    {
        Storage::fake('public');

        $unauthorized = $this->createAdmin('admin', ['manage_blog']);
        $galleryAdmin = $this->createAdmin('admin', ['manage_gallery']);

        // Guest redirected & unauthorized admin receives 403
        $this->get(route('admin.gallery.index'))->assertRedirect(route('admin.login'));
        $this->actingAs($unauthorized)->get(route('admin.gallery.index'))->assertStatus(403);
        $this->actingAs($unauthorized)->post(route('admin.gallery.store'), [])->assertStatus(403);

        $beaches = GalleryCategory::where('slug', 'beaches')->firstOrFail();
        $wildlife = GalleryCategory::where('slug', 'wildlife-safari')->firstOrFail();

        // Reject invalid non-image upload and too-small image
        $this->actingAs($galleryAdmin);
        $this->post(route('admin.gallery.store'), [
            'images' => [UploadedFile::fake()->create('malware.txt', 10, 'text/plain')],
            'default_status' => 'published',
        ])->assertSessionHasErrors('images.0');

        $this->post(route('admin.gallery.store'), [
            'images' => [UploadedFile::fake()->image('tiny.jpg', 80, 80)],
            'default_status' => 'published',
        ])->assertSessionHasErrors('images.0');

        // Multi-image upload with individual metadata
        $this->post(route('admin.gallery.store'), [
            'images' => [
                UploadedFile::fake()->image('mirissa-sunset.jpg', 1200, 800),
                UploadedFile::fake()->image('yala-leopard.jpg', 900, 1200),
            ],
            'default_category_id' => $beaches->id,
            'default_status' => 'published',
            'meta' => [
                0 => [
                    'title' => 'Mirissa Golden Sunset',
                    'caption' => 'Calm evening light on the southern coast.',
                    'alt_text' => 'Golden sunset over Mirissa beach in Sri Lanka',
                    'category_id' => $beaches->id,
                    'display_order' => 1,
                    'is_featured' => 1,
                ],
                1 => [
                    'title' => 'Yala Morning Safari',
                    'caption' => 'Wildlife encounter in Yala National Park.',
                    'alt_text' => 'Sri Lankan wildlife in Yala National Park',
                    'category_id' => $wildlife->id,
                    'display_order' => 2,
                ],
            ],
        ])->assertRedirect(route('admin.gallery.index'));

        $this->assertSame(2, GalleryImage::count());
        $mirissa = GalleryImage::where('title', 'Mirissa Golden Sunset')->firstOrFail();
        $yala = GalleryImage::where('title', 'Yala Morning Safari')->firstOrFail();

        // Original and thumbnail stored with unique UUID names (never raw filename)
        $this->assertStringNotContainsString('mirissa-sunset', $mirissa->image_path);
        Storage::disk('public')->assertExists($mirissa->image_path);
        if ($mirissa->thumbnail_path) {
            Storage::disk('public')->assertExists($mirissa->thumbnail_path);
        }

        // Draft photo is hidden from public gallery & feed
        $this->patch(route('admin.gallery.toggle-publish', $yala))->assertRedirect();
        $this->assertSame('draft', $yala->fresh()->status);

        $this->get('/gallery')
            ->assertStatus(200)
            ->assertSee('Mirissa Golden Sunset')
            ->assertDontSee('Yala Morning Safari');

        // Public feed returns strictly sanitized fields (no uploaded_by or internal image_path)
        $feed = $this->getJson('/gallery/feed?category=beaches')
            ->assertStatus(200)
            ->assertJsonCount(1, 'images')
            ->assertJsonPath('images.0.title', 'Mirissa Golden Sunset')
            ->assertJsonMissingPath('images.0.uploaded_by')
            ->assertJsonMissingPath('images.0.image_path');

        // Re-publish Yala + seed 12 more published photos to verify Load More pagination
        $this->patch(route('admin.gallery.toggle-publish', $yala))->assertRedirect();
        for ($i = 1; $i <= 12; $i++) {
            GalleryImage::create([
                'gallery_category_id' => $beaches->id,
                'title' => "Sri Lanka Moment {$i}",
                'alt_text' => "Sri Lanka photo {$i}",
                'image_path' => "gallery/originals/test-{$i}.jpg",
                'status' => 'published',
                'display_order' => $i + 5,
            ]);
        }

        $this->getJson('/gallery/feed?page=1')
            ->assertStatus(200)
            ->assertJsonCount(12, 'images')
            ->assertJsonPath('has_more', true)
            ->assertJsonPath('next_page', 2);

        $this->getJson('/gallery/feed?page=2')
            ->assertStatus(200)
            ->assertJsonCount(2, 'images')
            ->assertJsonPath('has_more', false);

        // Safe category deletion preserves images (uncategorizes rather than deleting)
        $this->delete(route('admin.gallery.categories.destroy', $wildlife))
            ->assertRedirect(route('admin.gallery.categories.index'));
        $this->assertDatabaseHas('gallery_images', ['id' => $yala->id, 'gallery_category_id' => null]);

        // Deleting image cleans up stored files
        $origPath = $mirissa->image_path;
        $thumbPath = $mirissa->thumbnail_path;
        $this->delete(route('admin.gallery.destroy', $mirissa))
            ->assertRedirect(route('admin.gallery.index'));
        Storage::disk('public')->assertMissing($origPath);
        if ($thumbPath) {
            Storage::disk('public')->assertMissing($thumbPath);
        }
    }
}
