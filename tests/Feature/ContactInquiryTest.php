<?php

namespace Tests\Feature;

use App\Mail\ContactInquiryAdminNotification;
use App\Mail\ContactInquiryCustomerAcknowledgement;
use App\Models\ContactInquiry;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactInquiryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Permission::firstOrCreate(['slug' => 'manage_tours'], ['name' => 'Tour Management']);
        Permission::firstOrCreate(['slug' => 'manage_contact_inquiries'], ['name' => 'Contact Inquiries']);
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

    public function test_contact_page_renders_verified_content_and_no_demo_data(): void
    {
        foreach (['/contact', '/contact.html'] as $path) {
            $this->get($path)
                ->assertStatus(200)
                ->assertSee("Let's Plan Your Sri Lankan Journey", false)
                ->assertSee('Get in Touch with Senuka Tours')
                ->assertSee('Tell Us About Your Travel Plans')
                ->assertSee('Here to Make Your Journey Easier')
                ->assertSee('Your Sri Lankan Adventure Starts with a Conversation')
                ->assertSee('tel:+94718075933', false)
                ->assertSee('https://wa.me/94718075933', false)
                ->assertSee('Siwmadura Pahala Gokarella, Gokarella, Sri Lanka 60522')
                ->assertSee('https://www.facebook.com/share/1FrLdnYYtP/', false)
                ->assertSee('https://www.instagram.com/senukatours?fqnt=eHFrYWZkdXM3eW1i', false)
                ->assertSee('https://www.tiktok.com/@senukatours5?_r=1&_t=ZS-9BzwtDVaXtx', false)
                ->assertSee('mailto:info@senukatours.lk', false)
                ->assertSee('hero-contact.jpg', false)
                ->assertSee('Plan a Trip')
                ->assertSee('privacy-policy.html', false)
                ->assertSee('Send My Enquiry')
                // Ensure no demo/unverified details or inline FAQ appear on Contact page
                ->assertDontSee('contactFaqAccordion')
                ->assertDontSee('85+')
                ->assertDontSee('Georgia')
                ->assertDontSee('Themepure')
                ->assertDontSee('Lorem Ipsum', false)
                ->assertDontSee('2025');
        }

        // Dedicated FAQ page renders all moved FAQs cleanly
        foreach (['/faq', '/faq.html'] as $faqPath) {
            $this->get($faqPath)
                ->assertStatus(200)
                ->assertSee('Frequently Asked Questions')
                ->assertSee('How can I arrange a private tour in Sri Lanka?')
                ->assertSee('Can I customize my travel itinerary?')
                ->assertSee('Do you provide airport transfers?')
                ->assertSee('Can I arrange a multi-day tour?')
                ->assertSee('How can I contact Senuka Tours?')
                ->assertSee('info@senukatours.lk')
                ->assertDontSee('Lorem Ipsum', false)
                ->assertDontSee('Themepure');
        }

        // Dedicated Privacy Policy page renders Senuka Tours policy cleanly
        foreach (['/privacy-policy', '/privacy-policy.html'] as $ppPath) {
            $this->get($ppPath)
                ->assertStatus(200)
                ->assertSee('Privacy Policy')
                ->assertSee('Senuka Tours')
                ->assertSee('Siwmadura Pahala Gokarella, Gokarella, Sri Lanka 60522')
                ->assertSee('info@senukatours.lk')
                ->assertDontSee('Lorem Ipsum', false)
                ->assertDontSee('Themepure');
        }
    }

    public function test_contact_form_validation_storage_duplicate_guard_honeypot_and_emails(): void
    {
        Mail::fake();

        // Validation errors on invalid/empty submission
        $this->from(route('contact.index'))
            ->post(route('contact.store'), [
                'name' => '',
                'email' => 'not-an-email',
                'phone' => 'abc',
                'subject' => 'Invalid Option',
                'travel_date' => now()->subDay()->toDateString(),
                'travellers' => 0,
                'message' => 'short',
            ])
            ->assertRedirect(route('contact.index'))
            ->assertSessionHasErrors(['name', 'email', 'phone', 'subject', 'travel_date', 'travellers', 'message', 'consent']);

        $this->assertSame(0, ContactInquiry::count());

        // Honeypot blocks bot silently without saving or sending email
        $this->post(route('contact.store'), [
            'name' => 'Spam Bot',
            'email' => 'bot@example.com',
            'phone' => '+44 7700 900077',
            'subject' => 'General Enquiry',
            'message' => 'This is a spam bot message attempting submission.',
            'consent' => '1',
            'website_url' => 'https://spam.example.com',
        ])->assertRedirect();

        $this->assertSame(0, ContactInquiry::count());
        Mail::assertNothingSent();

        // Valid submission saves to DB with unique reference number and sends both emails
        $payload = [
            'name' => 'Elena Rostova',
            'email' => 'elena@example.com',
            'phone' => '+44 7700 900123',
            'subject' => 'Customized Itinerary',
            'travel_date' => now()->addDays(20)->toDateString(),
            'travellers' => 3,
            'message' => 'We would love a 7-day private Sri Lanka tour covering Kandy, Ella, and Mirissa.',
            'consent' => '1',
        ];

        $this->post(route('contact.store'), $payload)
            ->assertRedirect(route('contact.index') . '#contact-form-section')
            ->assertSessionHas('contact_success')
            ->assertSessionHas('contact_reference');

        $this->assertSame(1, ContactInquiry::count());
        $inquiry = ContactInquiry::firstOrFail();

        $this->assertStringStartsWith('ST-', $inquiry->reference_number);
        $this->assertSame('Elena Rostova', $inquiry->name);
        $this->assertSame('elena@example.com', $inquiry->email);
        $this->assertSame('Customized Itinerary', $inquiry->subject);
        $this->assertSame(3, $inquiry->travellers);
        $this->assertTrue($inquiry->consent);
        $this->assertSame('new', $inquiry->status);

        Mail::assertSent(ContactInquiryAdminNotification::class, fn ($m) => $m->inquiry->id === $inquiry->id);
        Mail::assertSent(ContactInquiryCustomerAcknowledgement::class, fn ($m) => $m->hasTo('elena@example.com'));

        // Immediate duplicate submission is prevented
        $this->post(route('contact.store'), $payload)
            ->assertRedirect(route('contact.index') . '#contact-form-section')
            ->assertSessionHas('contact_success');

        $this->assertSame(1, ContactInquiry::count());
    }

    public function test_admin_contact_inquiry_permissions_and_management_workflow(): void
    {
        $superAdmin = $this->createAdmin('super_admin');
        $toursOnlyAdmin = $this->createAdmin('admin', ['manage_tours']);
        $contactAdmin = $this->createAdmin('admin', ['manage_contact_inquiries']);

        $inquiry = ContactInquiry::create([
            'reference_number' => ContactInquiry::generateReferenceNumber(),
            'name' => 'Marcus Vance',
            'email' => 'marcus@example.com',
            'phone' => '+61 412 345 678',
            'subject' => 'Airport Transfers',
            'travel_date' => now()->addDays(10)->toDateString(),
            'travellers' => 2,
            'message' => 'Need airport pickup from BIA to Kandy for two guests.',
            'consent' => true,
            'status' => 'new',
        ]);

        // Unauthenticated redirected to login
        $this->get(route('admin.contact-inquiries.index'))->assertRedirect(route('admin.login'));

        // Unauthorized admin receives 403
        $this->actingAs($toursOnlyAdmin);
        $this->get(route('admin.contact-inquiries.index'))->assertStatus(403);
        $this->get(route('admin.contact-inquiries.show', $inquiry))->assertStatus(403);
        $this->put(route('admin.contact-inquiries.update', $inquiry), ['status' => 'contacted'])->assertStatus(403);

        // Authorized admin can search, filter, view, and update status + notes
        $this->actingAs($contactAdmin);
        $this->get(route('admin.contact-inquiries.index', ['search' => 'Marcus', 'status' => 'new', 'subject' => 'Airport Transfers']))
            ->assertStatus(200)
            ->assertSee('Marcus Vance')
            ->assertSee($inquiry->reference_number);

        $this->get(route('admin.contact-inquiries.show', $inquiry))
            ->assertStatus(200)
            ->assertSee('Need airport pickup from BIA to Kandy')
            ->assertSee('wa.me/61412345678', false)
            ->assertSee('mailto:marcus@example.com', false);

        $this->put(route('admin.contact-inquiries.update', $inquiry), [
            'status' => 'contacted',
            'admin_notes' => 'Replied on WhatsApp with sedan quote.',
        ])->assertRedirect(route('admin.contact-inquiries.show', $inquiry));

        $inquiry->refresh();
        $this->assertSame('contacted', $inquiry->status);
        $this->assertSame('Replied on WhatsApp with sedan quote.', $inquiry->admin_notes);

        // Super Admin can delete
        $this->actingAs($superAdmin);
        $this->delete(route('admin.contact-inquiries.destroy', $inquiry))
            ->assertRedirect(route('admin.contact-inquiries.index'));
        $this->assertDatabaseMissing('contact_inquiries', ['id' => $inquiry->id]);
    }
}
