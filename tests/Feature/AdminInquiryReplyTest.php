<?php

namespace Tests\Feature;

use App\Mail\AdminInquiryReplyMail;
use App\Models\ContactInquiry;
use App\Models\Destination;
use App\Models\Permission;
use App\Models\Tour;
use App\Models\TourCategory;
use App\Models\TourInquiry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminInquiryReplyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Permission::firstOrCreate(['slug' => 'manage_inquiries'], ['name' => 'Tour Inquiries']);
        Permission::firstOrCreate(['slug' => 'manage_contact_inquiries'], ['name' => 'Contact Inquiries']);
        Permission::firstOrCreate(['slug' => 'manage_blog'], ['name' => 'Blog Management']);
    }

    private function createAdmin(string $role = 'admin', array $permissions = []): User
    {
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

    public function test_authorized_admin_can_send_email_reply_to_contact_inquiry_and_see_history(): void
    {
        Mail::fake();

        $unauthorized = $this->createAdmin('admin', ['manage_blog']);
        $contactAdmin = $this->createAdmin('admin', ['manage_contact_inquiries']);

        $inquiry = ContactInquiry::create([
            'reference_number' => ContactInquiry::generateReferenceNumber(),
            'name' => 'Nadia Silva',
            'email' => 'nadia@example.com',
            'phone' => '+94 77 111 2222',
            'subject' => 'Airport Transfers',
            'message' => 'Need pickup from BIA to Galle.',
            'consent' => true,
            'status' => 'new',
        ]);

        // Unauthorized admin cannot reply
        $this->actingAs($unauthorized)
            ->post(route('admin.contact-inquiries.reply', $inquiry), [
                'subject' => 'Unauthorized reply',
                'body' => 'Should be blocked.',
            ])
            ->assertStatus(403);

        // Authorized admin sends direct email reply from Admin Panel
        $this->actingAs($contactAdmin)
            ->post(route('admin.contact-inquiries.reply', $inquiry), [
                'subject' => 'Re: Airport Transfer Quote — Senuka Tours',
                'body' => 'Hello Nadia, we have a comfortable private sedan available for your BIA to Galle transfer.',
            ])
            ->assertRedirect(route('admin.contact-inquiries.show', $inquiry))
            ->assertSessionHas('success');

        Mail::assertSent(AdminInquiryReplyMail::class, function ($mail) {
            return $mail->hasTo('nadia@example.com')
                && $mail->replySubject === 'Re: Airport Transfer Quote — Senuka Tours';
        });

        $inquiry->refresh();
        $this->assertSame('contacted', $inquiry->status);
        $this->assertSame(1, $inquiry->replies()->count());

        // Reply history renders on the show page
        $this->get(route('admin.contact-inquiries.show', $inquiry))
            ->assertStatus(200)
            ->assertSee('Reply to Customer via Email')
            ->assertSee('Re: Airport Transfer Quote — Senuka Tours')
            ->assertSee('comfortable private sedan available');
    }

    public function test_authorized_admin_can_send_email_reply_to_tour_inquiry_and_see_history(): void
    {
        Mail::fake();

        $unauthorized = $this->createAdmin('admin', ['manage_blog']);
        $tourInquiryAdmin = $this->createAdmin('admin', ['manage_inquiries']);

        $category = TourCategory::create(['name' => 'Cultural', 'slug' => 'cultural', 'status' => 'active']);
        $destination = Destination::create(['name' => 'Ella', 'slug' => 'ella', 'status' => 'active']);
        $tour = Tour::create([
            'title' => 'Ella Scenic Escape',
            'slug' => 'ella-scenic-escape',
            'excerpt' => 'A scenic hill-country journey through Ella.',
            'description' => '<p>Full hill-country itinerary through Ella.</p>',
            'category_id' => $category->id,
            'destination_id' => $destination->id,
            'author_id' => $tourInquiryAdmin->id,
            'regular_price' => 450,
            'duration_days' => 3,
            'duration_nights' => 2,
            'status' => 'published',
            'published_at' => now(),
        ]);

        $inquiry = TourInquiry::create([
            'tour_id' => $tour->id,
            'name' => 'Liam OConnor',
            'email' => 'liam@example.com',
            'phone' => '+353 87 555 1234',
            'contact_method' => 'email',
            'message' => 'Can we customize this tour with a Yala safari?',
            'consent' => true,
            'status' => 'new',
        ]);

        // Unauthorized admin cannot reply
        $this->actingAs($unauthorized)
            ->post(route('admin.inquiries.reply', $inquiry), [
                'subject' => 'Blocked',
                'body' => 'Blocked body.',
            ])
            ->assertStatus(403);

        // Authorized admin sends direct email reply
        $this->actingAs($tourInquiryAdmin)
            ->post(route('admin.inquiries.reply', $inquiry), [
                'subject' => 'Re: Ella Scenic Escape — Custom Yala Option',
                'body' => 'Hi Liam, yes! We can easily extend your Ella itinerary to include a Yala morning safari.',
            ])
            ->assertRedirect(route('admin.inquiries.show', $inquiry))
            ->assertSessionHas('success');

        Mail::assertSent(AdminInquiryReplyMail::class, function ($mail) {
            return $mail->hasTo('liam@example.com')
                && $mail->replySubject === 'Re: Ella Scenic Escape — Custom Yala Option';
        });

        $inquiry->refresh();
        $this->assertSame('contacted', $inquiry->status);
        $this->assertSame(1, $inquiry->replies()->count());

        $this->get(route('admin.inquiries.show', $inquiry))
            ->assertStatus(200)
            ->assertSee('Reply to Customer via Email')
            ->assertSee('Re: Ella Scenic Escape — Custom Yala Option')
            ->assertSee('extend your Ella itinerary');
    }
}
