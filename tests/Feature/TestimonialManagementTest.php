<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Testimonial;
use App\Models\User;
use Database\Seeders\TestimonialSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TestimonialManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Permission::firstOrCreate(['slug' => 'manage_tours'], ['name' => 'Tour Management']);
        Permission::firstOrCreate(['slug' => 'manage_testimonials'], ['name' => 'Testimonial Management']);
    }

    private function createAdmin(string $role = 'admin', array $permissions = []): User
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

    public function test_testimonial_admin_permissions_and_full_crud_with_avatar_and_public_visibility(): void
    {
        Storage::fake('public');

        $superAdmin = $this->createAdmin('super_admin');
        $toursOnlyAdmin = $this->createAdmin('admin', ['manage_tours']);
        $testimonialAdmin = $this->createAdmin('admin', ['manage_testimonials']);

        // Unauthenticated redirected to login
        $this->get(route('admin.testimonials.index'))->assertRedirect(route('admin.login'));

        // Admin without manage_testimonials receives 403
        $this->actingAs($toursOnlyAdmin);
        $this->get(route('admin.testimonials.index'))->assertStatus(403);
        $this->post(route('admin.testimonials.store'), [])->assertStatus(403);

        // Authorized testimonial admin can create, edit, toggle status, and delete
        $this->actingAs($testimonialAdmin);
        $this->post(route('admin.testimonials.store'), [
            'customer_name' => 'Maya Fernando',
            'customer_location' => 'Toronto, Canada',
            'rating' => 5,
            'review' => 'Unforgettable 7-day Sri Lanka tour with Senuka Tours!',
            'source' => 'TripAdvisor',
            'avatar' => UploadedFile::fake()->image('maya.jpg', 300, 300),
            'is_featured' => '1',
            'status' => 'published',
            'sort_order' => 1,
        ])->assertRedirect(route('admin.testimonials.index'));

        $t = Testimonial::where('customer_name', 'Maya Fernando')->firstOrFail();
        $this->assertNotNull($t->avatar);
        Storage::disk('public')->assertExists($t->avatar);

        // Appears dynamically on BOTH Home (/) and About Us (/about & /about.html)
        $this->get(route('home'))
            ->assertStatus(200)
            ->assertSee('Maya Fernando')
            ->assertSee('Unforgettable 7-day Sri Lanka tour with Senuka Tours!');

        $this->get('/about.html')
            ->assertStatus(200)
            ->assertSee('Maya Fernando');

        // Toggle to draft hides it from public pages
        $this->patch(route('admin.testimonials.toggle-status', $t))->assertRedirect();
        $t->refresh();
        $this->assertSame('draft', $t->status);

        $this->get(route('home'))->assertDontSee('Maya Fernando');
        $this->get('/about')->assertDontSee('Maya Fernando');

        // Update review and avatar replacement cleans up old avatar
        $oldAvatar = $t->avatar;
        $this->put(route('admin.testimonials.update', $t), [
            'customer_name' => 'Maya F.',
            'customer_location' => 'Canada',
            'rating' => 4,
            'review' => 'Updated glowing review of Senuka Tours.',
            'source' => 'Google Reviews',
            'avatar' => UploadedFile::fake()->image('maya-new.jpg', 300, 300),
            'status' => 'published',
        ])->assertRedirect(route('admin.testimonials.index'));

        $t->refresh();
        Storage::disk('public')->assertMissing($oldAvatar);
        Storage::disk('public')->assertExists($t->avatar);

        // Super Admin can delete and avatar is cleaned up
        $newAvatar = $t->avatar;
        $this->actingAs($superAdmin);
        $this->delete(route('admin.testimonials.destroy', $t))
            ->assertRedirect(route('admin.testimonials.index'));
        $this->assertDatabaseMissing('testimonials', ['id' => $t->id]);
        Storage::disk('public')->assertMissing($newAvatar);
    }

    public function test_testimonial_seeder_is_idempotent(): void
    {
        $this->seed(TestimonialSeeder::class);
        $this->seed(TestimonialSeeder::class);

        $this->assertSame(6, Testimonial::published()->count());
    }
}
