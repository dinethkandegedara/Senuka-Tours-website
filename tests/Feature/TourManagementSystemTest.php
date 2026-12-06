<?php

namespace Tests\Feature;

use App\Models\Destination;
use App\Models\Permission;
use App\Models\Tour;
use App\Models\TourCategory;
use App\Models\User;
use Database\Seeders\TourSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TourManagementSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Permission::firstOrCreate(['slug' => 'manage_blog'], ['name' => 'Manage Blog']);
        Permission::firstOrCreate(['slug' => 'manage_tours'], ['name' => 'Manage Tours']);
        Permission::firstOrCreate(['slug' => 'manage_testimonials'], ['name' => 'Manage Testimonials']);
    }

    private function createAdmin(string $role = 'admin', array $permissions = ['manage_tours']): User
    {
        $user = User::create([
            'name' => ucfirst($role) . ' User',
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

    private function createCategory(array $overrides = []): TourCategory
    {
        return TourCategory::create(array_merge([
            'name' => 'Cultural Tours ' . uniqid(),
            'slug' => 'cultural-tours-' . uniqid(),
            'description' => 'Heritage and cultural journeys across Sri Lanka.',
            'status' => 'active',
        ], $overrides));
    }

    private function createDestination(array $overrides = []): Destination
    {
        return Destination::create(array_merge([
            'name' => 'Kandy ' . uniqid(),
            'slug' => 'kandy-' . uniqid(),
            'region' => 'Central Province',
            'country' => 'Sri Lanka',
            'short_description' => 'Historic hill capital and home to the Temple of the Tooth.',
            'status' => 'active',
        ], $overrides));
    }

    private function createTour(User $author, ?TourCategory $category = null, ?Destination $destination = null, array $overrides = []): Tour
    {
        $category = $category ?? $this->createCategory();
        $destination = $destination ?? $this->createDestination();

        return Tour::create(array_merge([
            'title' => 'Sigiriya & Kandy Heritage Tour',
            'slug' => 'sigiriya-kandy-heritage-tour-' . uniqid(),
            'excerpt' => 'Explore Sri Lanka\'s ancient kingdoms and UNESCO heritage.',
            'description' => '<p>Detailed itinerary across the Cultural Triangle.</p>',
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'author_id' => $author->id,
            'duration_days' => 5,
            'duration_nights' => 4,
            'duration_label' => '5 Days / 4 Nights',
            'regular_price' => 185000,
            'discounted_price' => 165000,
            'currency' => 'LKR',
            'price_label' => 'per_person',
            'status' => 'published',
            'published_at' => now()->subDay(),
            'is_featured' => false,
        ], $overrides));
    }

    public function test_unauthenticated_users_are_redirected_from_tour_admin_routes(): void
    {
        $this->get(route('admin.tours.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.tours.create'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.tour-categories.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.tour-destinations.index'))->assertRedirect(route('admin.login'));
    }

    public function test_admin_without_manage_tours_permission_receives_403(): void
    {
        $blogOnlyAdmin = $this->createAdmin('admin', ['manage_blog']);
        $this->actingAs($blogOnlyAdmin);

        $this->get(route('admin.tours.index'))->assertStatus(403);
        $this->get(route('admin.tours.create'))->assertStatus(403);
        $this->post(route('admin.tours.store'), [])->assertStatus(403);
        $this->get(route('admin.tour-categories.index'))->assertStatus(403);
        $this->get(route('admin.tour-destinations.index'))->assertStatus(403);
    }

    public function test_super_admin_and_manage_tours_admin_can_access_tour_management(): void
    {
        $superAdmin = $this->createAdmin('super_admin', []);
        $this->actingAs($superAdmin);
        $this->get(route('admin.tours.index'))->assertStatus(200);
        $this->get(route('admin.tour-categories.index'))->assertStatus(200);
        $this->get(route('admin.tour-destinations.index'))->assertStatus(200);

        $tourAdmin = $this->createAdmin('admin', ['manage_tours']);
        $this->actingAs($tourAdmin);
        $this->get(route('admin.tours.index'))->assertStatus(200);
        $this->get(route('admin.tours.create'))->assertStatus(200);
        $this->get(route('admin.tour-categories.index'))->assertStatus(200);
        $this->get(route('admin.tour-destinations.index'))->assertStatus(200);
    }

    public function test_admin_can_create_tour_with_itinerary_gallery_inclusions_and_xss_sanitization(): void
    {
        Storage::fake('public');

        $admin = $this->createAdmin('admin', ['manage_tours']);
        $category = $this->createCategory(['name' => 'Wildlife Safaris', 'slug' => 'wildlife-safaris']);
        $destination = $this->createDestination(['name' => 'Yala', 'slug' => 'yala']);

        $this->actingAs($admin);

        $response = $this->post(route('admin.tours.store'), [
            'title' => 'Yala Leopard Safari Adventure',
            'slug' => '',
            'excerpt' => 'Track leopards and elephants in Yala National Park.',
            'description' => '<p>Experience <strong>Yala</strong>.</p><script>alert("xss")</script>',
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'duration_days' => 3,
            'duration_nights' => 2,
            'duration_label' => '3 Days / 2 Nights',
            'regular_price' => 145000,
            'discounted_price' => 125000,
            'currency' => 'LKR',
            'price_label' => 'per_person',
            'min_group_size' => 2,
            'max_group_size' => 8,
            'difficulty' => 'easy',
            'languages' => 'English, Sinhala',
            'status' => 'published',
            'is_featured' => '1',
            'featured_image' => UploadedFile::fake()->image('yala-featured.jpg', 1200, 800),
            'gallery_images' => [
                UploadedFile::fake()->image('yala-1.jpg', 1000, 700),
                UploadedFile::fake()->image('yala-2.jpg', 1000, 700),
            ],
            'itinerary' => [
                [
                    'day_number' => 1,
                    'title' => 'Arrival & Evening Safari',
                    'description' => 'Check in to safari camp and embark on a sunset jeep drive.',
                    'location' => 'Yala Block 1',
                    'meals' => 'Dinner',
                    'accommodation' => 'Wilderness Safari Lodge',
                ],
                [
                    'day_number' => 2,
                    'title' => 'Full-Day Leopard Tracking',
                    'description' => 'Early morning and late afternoon game drives.',
                    'location' => 'Yala National Park',
                    'meals' => 'Breakfast, Lunch, Dinner',
                    'accommodation' => 'Wilderness Safari Lodge',
                ],
            ],
            'inclusions' => ['Private 4x4 Safari Jeep', 'Park Entrance Fees'],
            'exclusions' => ['International Airfare', 'Personal Tips'],
            'highlights' => ['Spot Sri Lankan leopards', 'Luxury tented camp stay'],
            'faqs' => [
                ['question' => 'When is the best time to visit?', 'answer' => 'February to July is peak leopard season.'],
            ],
            'seo_title' => 'Yala Leopard Safari | Senuka Tours',
            'meta_description' => '3-day guided Yala National Park safari with Senuka Tours.',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect();

        $tour = Tour::where('slug', 'yala-leopard-safari-adventure')->first();
        $this->assertNotNull($tour);
        $this->assertTrue($tour->is_featured);
        $this->assertStringNotContainsString('<script>', $tour->description);
        $this->assertStringContainsString('<strong>Yala</strong>', $tour->description);
        $this->assertNotNull($tour->featured_image);
        Storage::disk('public')->assertExists($tour->featured_image);

        $this->assertCount(2, $tour->images);
        foreach ($tour->images as $img) {
            Storage::disk('public')->assertExists($img->image_path);
        }

        $this->assertCount(2, $tour->itinerary);
        $this->assertCount(2, $tour->inclusions);
        $this->assertCount(2, $tour->exclusions);
        $this->assertCount(2, $tour->highlights);
        $this->assertCount(1, $tour->faqs);
    }

    public function test_tour_validation_rejects_invalid_discount_price_and_duplicate_slug(): void
    {
        $admin = $this->createAdmin('admin', ['manage_tours']);
        $category = $this->createCategory();
        $destination = $this->createDestination();
        $existing = $this->createTour($admin, $category, $destination, ['slug' => 'unique-sri-lanka-tour']);

        $this->actingAs($admin);

        // Discounted price higher than regular price
        $this->post(route('admin.tours.store'), [
            'title' => 'Invalid Pricing Tour',
            'slug' => 'invalid-pricing-tour',
            'excerpt' => 'Testing price validation.',
            'description' => '<p>Body text</p>',
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'regular_price' => 50000,
            'discounted_price' => 75000,
            'currency' => 'LKR',
            'price_label' => 'per_person',
            'duration_days' => 2,
            'status' => 'draft',
        ])->assertSessionHasErrors('discounted_price');

        // Duplicate manual slug
        $this->post(route('admin.tours.store'), [
            'title' => 'Duplicate Slug Tour',
            'slug' => $existing->slug,
            'excerpt' => 'Testing duplicate slug.',
            'description' => '<p>Body text</p>',
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'regular_price' => 50000,
            'currency' => 'LKR',
            'price_label' => 'per_person',
            'duration_days' => 2,
            'status' => 'draft',
        ])->assertSessionHasErrors('slug');
    }

    public function test_editing_published_tour_slug_creates_301_redirect_and_cleans_up_replaced_media(): void
    {
        Storage::fake('public');

        $admin = $this->createAdmin('admin', ['manage_tours']);
        $category = $this->createCategory();
        $destination = $this->createDestination();

        $oldFeatured = UploadedFile::fake()->image('old.jpg')->store('tours/featured', 'public');
        $oldGallery = UploadedFile::fake()->image('old-g.jpg')->store('tours/gallery', 'public');

        $tour = $this->createTour($admin, $category, $destination, [
            'title' => 'Original Ella Tour',
            'slug' => 'original-ella-tour',
            'featured_image' => $oldFeatured,
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);
        $galleryRecord = $tour->images()->create([
            'image_path' => $oldGallery,
            'sort_order' => 0,
        ]);

        $this->actingAs($admin);

        $response = $this->put(route('admin.tours.update', $tour), [
            'title' => 'Updated Ella Highland Tour',
            'slug' => 'updated-ella-highland-tour',
            'excerpt' => 'Updated short excerpt.',
            'description' => '<p>Updated detailed description.</p>',
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'duration_days' => 4,
            'duration_nights' => 3,
            'regular_price' => 120000,
            'currency' => 'LKR',
            'price_label' => 'per_person',
            'status' => 'published',
            'featured_image' => UploadedFile::fake()->image('new.jpg'),
            'remove_gallery_ids' => [$galleryRecord->id],
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect();

        $tour->refresh();
        $this->assertSame('updated-ella-highland-tour', $tour->slug);
        Storage::disk('public')->assertMissing($oldFeatured);
        Storage::disk('public')->assertExists($tour->featured_image);
        Storage::disk('public')->assertMissing($oldGallery);
        $this->assertCount(0, $tour->images);

        // Redirect record exists and old public URL returns 301 to new URL
        $this->assertDatabaseHas('tour_slug_redirects', [
            'old_slug' => 'original-ella-tour',
            'tour_id' => $tour->id,
        ]);

        $this->get(route('tours.show', 'original-ella-tour'))
            ->assertRedirect(route('tours.show', 'updated-ella-highland-tour'))
            ->assertStatus(301);
    }

    public function test_draft_and_scheduled_tours_are_hidden_publicly_but_previewable_by_admin(): void
    {
        $admin = $this->createAdmin('admin', ['manage_tours']);
        $category = $this->createCategory();
        $destination = $this->createDestination();

        $draftTour = $this->createTour($admin, $category, $destination, [
            'title' => 'Secret Draft Tour',
            'slug' => 'secret-draft-tour',
            'status' => 'draft',
            'published_at' => null,
        ]);

        $scheduledTour = $this->createTour($admin, $category, $destination, [
            'title' => 'Future Scheduled Tour',
            'slug' => 'future-scheduled-tour',
            'status' => 'scheduled',
            'published_at' => now()->addDays(5),
        ]);

        $publishedTour = $this->createTour($admin, $category, $destination, [
            'title' => 'Live Published Tour',
            'slug' => 'live-published-tour',
            'status' => 'published',
            'published_at' => now()->subHour(),
        ]);

        // Public catalogue shows only published tour
        $this->get(route('tours.index'))
            ->assertStatus(200)
            ->assertSee('Live Published Tour')
            ->assertDontSee('Secret Draft Tour')
            ->assertDontSee('Future Scheduled Tour');

        // Public direct URLs return 404 for draft and future scheduled
        $this->get(route('tours.show', $draftTour->slug))->assertStatus(404);
        $this->get(route('tours.show', $scheduledTour->slug))->assertStatus(404);
        $this->get(route('tours.show', $publishedTour->slug))->assertStatus(200);

        // Authenticated admin can preview draft without publishing it
        $this->actingAs($admin);
        $this->get(route('admin.tours.preview', $draftTour))
            ->assertStatus(200)
            ->assertSee('Secret Draft Tour')
            ->assertSee('Administrator Tour Preview Mode');

        $draftTour->refresh();
        $this->assertSame('draft', $draftTour->status);

        // Toggle publish publishes the draft, then toggles back to draft
        $this->patch(route('admin.tours.toggle-publish', $draftTour))->assertRedirect();
        $draftTour->refresh();
        $this->assertSame('published', $draftTour->status);

        $this->patch(route('admin.tours.toggle-publish', $draftTour))->assertRedirect();
        $draftTour->refresh();
        $this->assertSame('draft', $draftTour->status);
    }

    public function test_deleting_tour_soft_deletes_record_and_removes_uploaded_files(): void
    {
        Storage::fake('public');

        $admin = $this->createAdmin('admin', ['manage_tours']);
        $featured = UploadedFile::fake()->image('delete-me.jpg')->store('tours/featured', 'public');
        $tour = $this->createTour($admin, null, null, ['featured_image' => $featured]);

        $this->actingAs($admin);

        $this->delete(route('admin.tours.destroy', $tour))
            ->assertRedirect(route('admin.tours.index'));

        $this->assertSoftDeleted('tours', ['id' => $tour->id]);
        Storage::disk('public')->assertMissing($featured);
    }

    public function test_tour_categories_crud_and_safe_reassignment_on_delete(): void
    {
        $admin = $this->createAdmin('admin', ['manage_tours']);
        $this->actingAs($admin);

        // Create category
        $this->post(route('admin.tour-categories.store'), [
            'name' => 'Adventure Tours',
            'slug' => 'adventure-tours',
            'description' => 'Active outdoor tours.',
            'status' => 'active',
        ])->assertRedirect(route('admin.tour-categories.index'));

        $cat1 = TourCategory::where('slug', 'adventure-tours')->firstOrFail();
        $cat2 = $this->createCategory(['name' => 'Cultural Tours', 'slug' => 'cultural-tours']);

        $tour = $this->createTour($admin, $cat1);

        // Deleting cat1 with tours should safely reassign to cat2
        $this->delete(route('admin.tour-categories.destroy', $cat1), [
            'reassign_category_id' => $cat2->id,
        ])->assertRedirect(route('admin.tour-categories.index'));

        $this->assertDatabaseMissing('tour_categories', ['id' => $cat1->id]);
        $tour->refresh();
        $this->assertSame($cat2->id, $tour->category_id);
    }

    public function test_destinations_crud(): void
    {
        $admin = $this->createAdmin('admin', ['manage_tours']);
        $this->actingAs($admin);

        $this->post(route('admin.tour-destinations.store'), [
            'name' => 'Galle Fort',
            'slug' => 'galle-fort',
            'region' => 'Southern Province',
            'country' => 'Sri Lanka',
            'short_description' => 'UNESCO Dutch colonial fortress.',
            'status' => 'active',
        ])->assertRedirect(route('admin.tour-destinations.index'));

        $dest = Destination::where('slug', 'galle-fort')->firstOrFail();

        $this->put(route('admin.tour-destinations.update', $dest), [
            'name' => 'Galle & South Coast',
            'slug' => 'galle-south-coast',
            'region' => 'Southern Province',
            'country' => 'Sri Lanka',
            'short_description' => 'Updated southern coast description.',
            'status' => 'active',
        ])->assertRedirect(route('admin.tour-destinations.index'));

        $dest->refresh();
        $this->assertSame('galle-south-coast', $dest->slug);

        $this->delete(route('admin.tour-destinations.destroy', $dest))
            ->assertRedirect(route('admin.tour-destinations.index'));

        $this->assertDatabaseMissing('destinations', ['id' => $dest->id]);
    }

    public function test_public_catalogue_filters_search_sorting_pagination_and_seo(): void
    {
        $admin = $this->createAdmin('admin', ['manage_tours']);
        $cultural = $this->createCategory(['name' => 'Cultural', 'slug' => 'cultural']);
        $wildlife = $this->createCategory(['name' => 'Wildlife', 'slug' => 'wildlife']);
        $kandy = $this->createDestination(['name' => 'Kandy', 'slug' => 'kandy']);
        $yala = $this->createDestination(['name' => 'Yala', 'slug' => 'yala']);

        $t1 = $this->createTour($admin, $cultural, $kandy, [
            'title' => 'Kandy Temple Express',
            'slug' => 'kandy-temple-express',
            'regular_price' => 50000,
            'discounted_price' => null,
            'duration_days' => 2,
            'seo_title' => 'Kandy Temple Express SEO Title',
            'meta_description' => 'Custom SEO meta description for Kandy Temple Express.',
        ]);

        $t2 = $this->createTour($admin, $wildlife, $yala, [
            'title' => 'Yala Luxury Safari',
            'slug' => 'yala-luxury-safari',
            'regular_price' => 250000,
            'discounted_price' => 220000,
            'duration_days' => 5,
        ]);

        // Category filter
        $this->get(route('tours.category', 'cultural'))
            ->assertStatus(200)
            ->assertSee('Kandy Temple Express')
            ->assertDontSee('Yala Luxury Safari');

        // Destination filter & destination showcase page
        $this->get(route('tours.destination', 'yala'))
            ->assertStatus(200)
            ->assertSee('Yala Luxury Safari')
            ->assertDontSee('Kandy Temple Express');

        $this->get(route('destinations.show', 'kandy'))
            ->assertStatus(200)
            ->assertSee('Kandy')
            ->assertSee('Kandy Temple Express');

        // Search filter
        $this->get(route('tours.index', ['search' => 'Yala Luxury']))
            ->assertStatus(200)
            ->assertSee('Yala Luxury Safari')
            ->assertDontSee('Kandy Temple Express');

        // Price filter
        $this->get(route('tours.index', ['min_price' => 100000, 'max_price' => 300000]))
            ->assertStatus(200)
            ->assertSee('Yala Luxury Safari')
            ->assertDontSee('Kandy Temple Express');

        // Sort price_asc puts Kandy Temple Express before Yala Luxury Safari
        $this->get(route('tours.index', ['sort' => 'price_asc']))
            ->assertStatus(200)
            ->assertSeeInOrder(['Kandy Temple Express', 'Yala Luxury Safari']);

        // Single tour page SEO & Open Graph tags
        $this->get(route('tours.show', $t1->slug))
            ->assertStatus(200)
            ->assertSee('<title>Kandy Temple Express SEO Title</title>', false)
            ->assertSee('Custom SEO meta description for Kandy Temple Express.')
            ->assertSee('property="og:title"', false)
            ->assertSee('rel="canonical"', false);

        // Invalid slug returns 404
        $this->get(route('tours.show', 'non-existent-tour-slug'))->assertStatus(404);
    }

    public function test_tour_seeder_is_idempotent_and_uses_existing_local_assets(): void
    {
        $this->seed(TourSeeder::class);
        $this->seed(TourSeeder::class);

        $this->assertSame(7, TourCategory::count());
        $this->assertSame(10, Destination::count());
        $this->assertSame(12, Tour::published()->count());

        // Pagination check on seeded 12 tours (per page = 9 -> page 2 has 3 tours)
        $this->get(route('tours.index'))->assertStatus(200);
        $this->get(route('tours.index', ['page' => 2]))->assertStatus(200);

        // Verify all seeded featured images exist in public/
        foreach (Tour::all() as $tour) {
            $this->assertNotNull($tour->featured_image);
            $this->assertFileExists(public_path($tour->featured_image));
        }
    }
}
