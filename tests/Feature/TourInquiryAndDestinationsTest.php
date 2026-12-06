<?php

namespace Tests\Feature;

use App\Mail\TourInquiryAdminNotification;
use App\Mail\TourInquiryCustomerAcknowledgement;
use App\Models\Activity;
use App\Models\Destination;
use App\Models\Permission;
use App\Models\Tour;
use App\Models\TourCategory;
use App\Models\TourInquiry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TourInquiryAndDestinationsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Permission::firstOrCreate(['slug' => 'manage_blog'], ['name' => 'Manage Blog']);
        Permission::firstOrCreate(['slug' => 'manage_tours'], ['name' => 'Manage Tours']);
        Permission::firstOrCreate(['slug' => 'manage_inquiries'], ['name' => 'Tour Inquiry Management']);
        Permission::firstOrCreate(['slug' => 'manage_testimonials'], ['name' => 'Manage Testimonials']);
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

    private function createPublishedTour(User $author, array $overrides = []): Tour
    {
        $category = TourCategory::firstOrCreate(
            ['slug' => 'cultural-tours'],
            ['name' => 'Cultural Tours', 'status' => 'active']
        );
        $dest = Destination::firstOrCreate(
            ['slug' => 'kandy'],
            ['name' => 'Kandy', 'image' => 'assets/img/tour/01.jpg', 'status' => 'active']
        );

        $tour = Tour::create(array_merge([
            'category_id' => $category->id,
            'destination_id' => $dest->id,
            'author_id' => $author->id,
            'title' => 'Grand Sri Lanka Heritage Tour',
            'slug' => 'grand-sri-lanka-heritage-' . uniqid(),
            'excerpt' => 'Explore Kandy, Sigiriya, and Ella.',
            'description' => '<p>Full Sri Lanka itinerary.</p>',
            'duration_days' => 5,
            'duration_nights' => 4,
            'regular_price' => 195000,
            'currency' => 'LKR',
            'price_label' => 'per_person',
            'status' => 'published',
            'published_at' => now()->subDay(),
        ], $overrides));

        $tour->destinations()->sync([$dest->id]);

        return $tour;
    }

    public function test_one_tour_can_have_many_destinations_and_destination_grid_filters_properly(): void
    {
        Storage::fake('public');

        $admin = $this->createAdmin('admin', ['manage_tours']);
        $category = TourCategory::create(['name' => 'Multi-Day', 'slug' => 'multi-day', 'status' => 'active']);
        $kandy = Destination::create(['name' => 'Kandy', 'slug' => 'kandy', 'image' => 'assets/img/tour/01.jpg', 'status' => 'active']);
        $ella = Destination::create(['name' => 'Ella', 'slug' => 'ella', 'image' => 'assets/img/tour/02.jpg', 'status' => 'active']);
        $yala = Destination::create(['name' => 'Yala', 'slug' => 'yala', 'image' => 'assets/img/tour/03.jpg', 'status' => 'active']);

        $this->actingAs($admin);

        // Create destination with image upload
        $this->post(route('admin.tour-destinations.store'), [
            'name' => 'Galle Fort',
            'slug' => 'galle-fort',
            'description' => 'UNESCO heritage fortress.',
            'image' => UploadedFile::fake()->image('galle.jpg', 800, 600),
            'status' => 'active',
        ])->assertRedirect(route('admin.tour-destinations.index'));

        $galle = Destination::where('slug', 'galle-fort')->firstOrFail();
        $this->assertNotNull($galle->image);
        Storage::disk('public')->assertExists($galle->image);

        // Create tour linked to 3 destinations (Kandy, Ella, Yala)
        $this->post(route('admin.tours.store'), [
            'title' => 'Highlands to Safari Circuit',
            'excerpt' => 'Multi-location Sri Lanka journey.',
            'description' => '<p>Visits Kandy, Ella, and Yala.</p>',
            'category_id' => $category->id,
            'destination_ids' => [$kandy->id, $ella->id, $yala->id],
            'duration_days' => 6,
            'duration_nights' => 5,
            'regular_price' => 240000,
            'currency' => 'LKR',
            'price_label' => 'per_person',
            'status' => 'published',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $tour = Tour::where('slug', 'highlands-to-safari-circuit')->firstOrFail();
        $this->assertCount(3, $tour->destinations);

        // Public destinations grid page shows all active destinations with links to /tours/destination/{slug}
        $this->get(route('destinations.index'))
            ->assertStatus(200)
            ->assertSee('Kandy')
            ->assertSee('Ella')
            ->assertSee('Yala')
            ->assertSee(route('tours.destination', 'ella'));

        // Filtering by secondary destination 'ella' or 'yala' returns the multi-destination tour
        $this->get(route('tours.destination', 'ella'))
            ->assertStatus(200)
            ->assertSee('Highlands to Safari Circuit');

        $this->get(route('tours.destination', 'yala'))
            ->assertStatus(200)
            ->assertSee('Highlands to Safari Circuit');
    }

    public function test_activities_admin_crud_multi_activity_tours_and_public_filtering(): void
    {
        Storage::fake('public');

        $admin = $this->createAdmin('admin', ['manage_tours']);
        $category = TourCategory::create(['name' => 'Adventure', 'slug' => 'adventure', 'status' => 'active']);
        $this->actingAs($admin);

        // Admin creates activity with image
        $this->post(route('admin.tour-activities.store'), [
            'name' => 'Whale Watching',
            'slug' => 'whale-watching',
            'description' => 'Spot blue whales off Mirissa.',
            'image' => UploadedFile::fake()->image('whale.jpg', 800, 600),
            'status' => 'active',
        ])->assertRedirect(route('admin.tour-activities.index'));

        $whale = Activity::where('slug', 'whale-watching')->firstOrFail();
        $this->assertNotNull($whale->image);
        Storage::disk('public')->assertExists($whale->image);

        $trek = Activity::create(['name' => 'Mountain Trekking', 'slug' => 'mountain-trekking', 'status' => 'active']);

        // Create tour linked to both activities
        $this->post(route('admin.tours.store'), [
            'title' => 'Coast to Peaks Experience',
            'excerpt' => 'Whale watching and mountain trekking.',
            'description' => '<p>Combined Sri Lanka adventure.</p>',
            'category_id' => $category->id,
            'activity_ids' => [$whale->id, $trek->id],
            'duration_days' => 4,
            'duration_nights' => 3,
            'regular_price' => 175000,
            'currency' => 'LKR',
            'price_label' => 'per_person',
            'status' => 'published',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $tour = Tour::where('slug', 'coast-to-peaks-experience')->firstOrFail();
        $this->assertCount(2, $tour->activities);

        // Public /activities and /activities.html display activities with filter links
        $this->get('/activities')
            ->assertStatus(200)
            ->assertSee('Whale Watching')
            ->assertSee(route('tours.activity', 'whale-watching'));

        $this->get('/activities.html')->assertStatus(200)->assertSee('Mountain Trekking');

        // Filtering by activity returns the associated tour
        $this->get(route('tours.activity', 'whale-watching'))
            ->assertStatus(200)
            ->assertSee('Coast to Peaks Experience');
    }

    public function test_public_tour_inquiry_submission_saves_with_correct_tour_and_sends_both_emails(): void
    {
        Mail::fake();
        config(['mail.admin_email' => 'inquiries@senukatours.com']);

        $admin = $this->createAdmin('super_admin');
        $tour = $this->createPublishedTour($admin, ['title' => 'Yala Luxury Leopard Safari', 'slug' => 'yala-luxury-leopard-safari']);

        // Tour details page shows selected tour title in the inquiry form
        $this->get(route('tours.show', $tour->slug))
            ->assertStatus(200)
            ->assertSee('Inquire About This Tour')
            ->assertSee('Yala Luxury Leopard Safari');

        // Submit inquiry via AJAX JSON
        $response = $this->postJson(route('tours.inquire', $tour->slug), [
            'name' => 'Amara Perera',
            'email' => 'amara@example.com',
            'phone' => '+94 77 555 1234',
            'travel_date' => now()->addDays(15)->format('Y-m-d'),
            'travellers' => 4,
            'contact_method' => 'whatsapp',
            'message' => 'Interested in private jeep and child-friendly lodge.',
            'consent' => '1',
        ]);

        $response->assertStatus(201)
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('tour_inquiries', [
            'tour_id' => $tour->id,
            'name' => 'Amara Perera',
            'email' => 'amara@example.com',
            'phone' => '+94 77 555 1234',
            'travellers' => 4,
            'contact_method' => 'whatsapp',
            'consent' => true,
            'status' => 'new',
        ]);

        Mail::assertSent(TourInquiryAdminNotification::class, function ($mail) use ($tour) {
            return $mail->hasTo('inquiries@senukatours.com')
                && $mail->inquiry->tour_id === $tour->id;
        });

        Mail::assertSent(TourInquiryCustomerAcknowledgement::class, function ($mail) use ($tour) {
            return $mail->hasTo('amara@example.com')
                && $mail->inquiry->tour_id === $tour->id;
        });

        // Rapid duplicate submission within 60 seconds does not create a second record
        $this->postJson(route('tours.inquire', $tour->slug), [
            'name' => 'Amara Perera',
            'email' => 'amara@example.com',
            'phone' => '+94 77 555 1234',
            'contact_method' => 'whatsapp',
            'consent' => '1',
        ])->assertStatus(200)->assertJson(['duplicate' => true]);

        $this->assertSame(1, TourInquiry::count());
    }

    public function test_inquiry_validation_honeypot_and_draft_tour_protection(): void
    {
        Mail::fake();

        $admin = $this->createAdmin('super_admin');
        $tour = $this->createPublishedTour($admin);
        $draftTour = $this->createPublishedTour($admin, ['status' => 'draft', 'slug' => 'draft-secret-tour']);

        // Draft tour cannot receive inquiries
        $this->postJson(route('tours.inquire', $draftTour->slug), [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '+94771234567',
            'contact_method' => 'email',
            'consent' => '1',
        ])->assertStatus(404);

        // Missing required fields & past travel date fail validation
        $this->postJson(route('tours.inquire', $tour->slug), [
            'name' => '',
            'email' => 'not-an-email',
            'phone' => '',
            'travel_date' => now()->subDays(2)->format('Y-m-d'),
            'contact_method' => 'telegram',
            'consent' => '0',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'phone', 'travel_date', 'contact_method', 'consent']);

        // Honeypot filled by spam bot returns 200 without storing or emailing
        $this->postJson(route('tours.inquire', $tour->slug), [
            'website_url' => 'https://spam-bot.example.com',
            'name' => 'Spam Bot',
            'email' => 'spam@example.com',
            'phone' => '12345',
            'contact_method' => 'email',
            'consent' => '1',
        ])->assertStatus(200)->assertJson(['success' => true]);

        $this->assertSame(0, TourInquiry::count());
        Mail::assertNothingSent();
    }

    public function test_inquiry_admin_permission_isolation_and_management_workflow(): void
    {
        $superAdmin = $this->createAdmin('super_admin');
        $toursOnlyAdmin = $this->createAdmin('admin', ['manage_tours']);
        $inquiryAdmin = $this->createAdmin('admin', ['manage_inquiries']);

        $tour = $this->createPublishedTour($superAdmin);
        $inquiry = TourInquiry::create([
            'tour_id' => $tour->id,
            'name' => 'Nimal Silva',
            'email' => 'nimal@example.com',
            'phone' => '+94 71 222 3344',
            'contact_method' => 'phone',
            'message' => 'Looking for April dates.',
            'consent' => true,
            'status' => 'new',
        ]);

        // Unauthenticated redirected to login
        $this->get(route('admin.inquiries.index'))->assertRedirect(route('admin.login'));

        // Admin with ONLY manage_tours is strictly forbidden (403)
        $this->actingAs($toursOnlyAdmin);
        $this->get(route('admin.inquiries.index'))->assertStatus(403);
        $this->get(route('admin.inquiries.show', $inquiry))->assertStatus(403);
        $this->put(route('admin.inquiries.update', $inquiry), ['status' => 'contacted'])->assertStatus(403);

        // Admin with manage_inquiries can list, search, filter, view, and update status + notes
        $this->actingAs($inquiryAdmin);
        $this->get(route('admin.inquiries.index'))
            ->assertStatus(200)
            ->assertSee('Nimal Silva')
            ->assertSee($tour->title);

        $this->get(route('admin.inquiries.index', ['search' => 'nimal@example.com', 'status' => 'new', 'tour_id' => $tour->id]))
            ->assertStatus(200)
            ->assertSee('Nimal Silva');

        $this->get(route('admin.inquiries.show', $inquiry))
            ->assertStatus(200)
            ->assertSee('Nimal Silva')
            ->assertSee('wa.me/94712223344');

        $this->put(route('admin.inquiries.update', $inquiry), [
            'status' => 'contacted',
            'admin_notes' => 'Sent custom itinerary and LKR quote via WhatsApp.',
        ])->assertRedirect(route('admin.inquiries.show', $inquiry));

        $inquiry->refresh();
        $this->assertSame('contacted', $inquiry->status);
        $this->assertSame('Sent custom itinerary and LKR quote via WhatsApp.', $inquiry->admin_notes);

        // Super Admin also has full access
        $this->actingAs($superAdmin);
        $this->get(route('admin.inquiries.index'))->assertStatus(200);
        $this->delete(route('admin.inquiries.destroy', $inquiry))
            ->assertRedirect(route('admin.inquiries.index'));
        $this->assertDatabaseMissing('tour_inquiries', ['id' => $inquiry->id]);
    }
}
