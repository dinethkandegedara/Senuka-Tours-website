<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class WhatsAppSettingsTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role = 'admin'): User
    {
        return User::create([
            'name' => ucfirst($role) . ' User',
            'email' => uniqid($role . '_') . '@senukatours.com',
            'password' => Hash::make('AdminPassword123!'),
            'role' => $role,
            'status' => 'active',
        ]);
    }

    public function test_whatsapp_settings_access_control_update_and_public_widget_visibility(): void
    {
        $superAdmin = $this->createUser('super_admin');
        $regularAdmin = $this->createUser('admin');

        // Guest is redirected to admin login
        $this->get(route('admin.settings.whatsapp'))
            ->assertRedirect(route('admin.login'));

        // Regular admin receives 403
        $this->actingAs($regularAdmin);
        $this->get(route('admin.settings.whatsapp'))->assertStatus(403);
        $this->put(route('admin.settings.whatsapp.update'), [])->assertStatus(403);

        // Super Admin can view settings page
        $this->actingAs($superAdmin);
        $this->get(route('admin.settings.whatsapp'))
            ->assertStatus(200)
            ->assertSee('Save WhatsApp Settings')
            ->assertSee('Live Corner Preview');

        // Super Admin updates WhatsApp settings
        $this->put(route('admin.settings.whatsapp.update'), [
            'whatsapp_enabled' => '1',
            'whatsapp_phone' => '+94 77 987 6543',
            'whatsapp_label' => 'Message Senuka Tours',
            'whatsapp_message' => 'Hello! I want to plan a Sri Lanka trip.',
        ])->assertRedirect(route('admin.settings.whatsapp'));

        $this->assertSame('1', SiteSetting::getValue('whatsapp_enabled'));
        $this->assertSame('+94 77 987 6543', SiteSetting::getValue('whatsapp_phone'));
        $this->assertSame('Message Senuka Tours', SiteSetting::getValue('whatsapp_label'));

        $expectedUrl = 'https://wa.me/94779876543?text=' . rawurlencode('Hello! I want to plan a Sri Lanka trip.');

        // Public JSON config reflects updated settings
        $this->getJson(route('whatsapp.config'))
            ->assertStatus(200)
            ->assertJson([
                'enabled' => true,
                'label' => 'Message Senuka Tours',
                'url' => $expectedUrl,
            ]);

        // Public Blade pages render the floating WhatsApp button with updated link & label
        foreach (['/', '/tours', '/blog', '/about'] as $path) {
            $this->get($path)
                ->assertStatus(200)
                ->assertSee('st-wa-float')
                ->assertSee('https://wa.me/94779876543', false)
                ->assertSee('Message Senuka Tours');
        }

        // Disabling the floating button hides it across public pages and JSON config
        $this->put(route('admin.settings.whatsapp.update'), [
            'whatsapp_enabled' => '0',
            'whatsapp_phone' => '+94 77 987 6543',
            'whatsapp_label' => 'Message Senuka Tours',
            'whatsapp_message' => 'Hello!',
        ])->assertRedirect(route('admin.settings.whatsapp'));

        $this->getJson(route('whatsapp.config'))
            ->assertStatus(200)
            ->assertJson(['enabled' => false]);

        foreach (['/', '/tours', '/blog', '/about'] as $path) {
            $this->get($path)
                ->assertStatus(200)
                ->assertDontSee('class="st-wa-float"', false);
        }
    }
}
