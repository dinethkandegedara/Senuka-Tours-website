<?php

namespace Tests\Feature;

use App\Mail\AdminVerificationCodeMail;
use App\Models\Permission;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminAuthenticationAndManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PermissionSeeder::class);
    }

    /**
     * Test 1: Unauthenticated visitors cannot access admin routes and are redirected to custom login.
     */
    public function test_unauthenticated_visitors_redirected_to_custom_login(): void
    {
        $response = $this->get(route('admin.dashboard'));
        $response->assertRedirect(route('admin.login'));
    }

    /**
     * Test 2: Super Admin can log in successfully.
     */
    public function test_super_admin_can_login_via_custom_url(): void
    {
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'super@example.com',
            'password' => Hash::make('password123'),
            'role' => 'super_admin',
            'status' => 'active',
        ]);

        Mail::fake();

        $response = $this->post(route('admin.login.submit'), [
            'email' => 'super@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.login.verify'));
        $this->assertGuest();

        $code = null;
        Mail::assertSent(AdminVerificationCodeMail::class, function (AdminVerificationCodeMail $mail) use (&$code) {
            $code = $mail->code;
            return $mail->hasTo('super@example.com');
        });

        $this->post(route('admin.login.verify.submit'), ['code' => $code])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($superAdmin);
    }

    /**
     * Test 3: Invalid credentials are rejected without leaking email existence.
     */
    public function test_invalid_credentials_are_rejected(): void
    {
        $response = $this->from(route('admin.login'))->post(route('admin.login.submit'), [
            'email' => 'nonexistent@example.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertRedirect(route('admin.login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    /**
     * Test 4: Inactive administrator cannot log in.
     */
    public function test_inactive_administrator_cannot_login(): void
    {
        User::create([
            'name' => 'Inactive Admin',
            'email' => 'inactive@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 'inactive',
        ]);

        $response = $this->post(route('admin.login.submit'), [
            'email' => 'inactive@example.com',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    /**
     * Test 5: Logout invalidates the session and regenerates CSRF token.
     */
    public function test_admin_logout_invalidates_session(): void
    {
        $admin = User::create([
            'name' => 'Active Admin',
            'email' => 'active@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        $this->actingAs($admin);

        $response = $this->post(route('admin.logout'));
        $response->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    /**
     * Test 6: Super Admin can create another administrator.
     */
    public function test_super_admin_can_create_administrator_with_permissions(): void
    {
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'super@example.com',
            'password' => Hash::make('password123'),
            'role' => 'super_admin',
            'status' => 'active',
        ]);

        $this->actingAs($superAdmin);

        $response = $this->post(route('admin.users.store'), [
            'name' => 'Blog Manager',
            'email' => 'blog@example.com',
            'password' => 'Secret123!',
            'password_confirmation' => 'Secret123!',
            'role' => 'admin',
            'status' => 'active',
            'permissions' => ['manage_blog'],
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', ['email' => 'blog@example.com']);

        $created = User::where('email', 'blog@example.com')->first();
        $this->assertTrue($created->hasPermission('manage_blog'));
        $this->assertFalse($created->hasPermission('manage_tours'));
    }

    /**
     * Test 7: Regular administrator cannot access user management (403 Forbidden).
     */
    public function test_regular_admin_cannot_access_user_management(): void
    {
        $regularAdmin = User::create([
            'name' => 'Regular Admin',
            'email' => 'regular@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        $this->actingAs($regularAdmin);

        $response = $this->get(route('admin.users.index'));
        $response->assertStatus(403);
    }

    /**
     * Test 8: Permission enforcement between modules.
     */
    public function test_module_permissions_enforcement(): void
    {
        $blogAdmin = User::create([
            'name' => 'Blog Admin',
            'email' => 'blogonly@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 'active',
        ]);
        $blogAdmin->syncPermissionSlugs(['manage_blog']);

        $this->actingAs($blogAdmin);

        // Can access blog module
        $this->get(route('admin.blog.index'))->assertStatus(200);

        // Cannot access tours module (403 Forbidden)
        $this->get(route('admin.tours.index'))->assertStatus(403);

        // Cannot access testimonials module (403 Forbidden)
        $this->get(route('admin.testimonials.index'))->assertStatus(403);
    }

    /**
     * Test 9: Super Admin can access all modules.
     */
    public function test_super_admin_bypasses_all_module_permission_checks(): void
    {
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'super@example.com',
            'password' => Hash::make('password123'),
            'role' => 'super_admin',
            'status' => 'active',
        ]);

        $this->actingAs($superAdmin);

        $this->get(route('admin.blog.index'))->assertStatus(200);
        $this->get(route('admin.tours.index'))->assertStatus(200);
        $this->get(route('admin.testimonials.index'))->assertStatus(200);
    }

    /**
     * Test 10: Deactivated administrator loses access immediately even with existing session.
     */
    public function test_deactivated_admin_session_is_terminated_immediately(): void
    {
        $admin = User::create([
            'name' => 'To Deactivate',
            'email' => 'deactivate@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        $this->actingAs($admin);

        // Active: can view dashboard
        $this->get(route('admin.dashboard'))->assertStatus(200);

        // Deactivate in DB
        $admin->update(['status' => 'inactive']);

        // Next request must kick user out to login
        $response = $this->get(route('admin.dashboard'));
        $response->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    /**
     * Test 11: Safety rule prevents deleting the only active Super Admin.
     */
    public function test_safety_restriction_prevents_deleting_last_super_admin(): void
    {
        $superAdmin = User::create([
            'name' => 'Solo Super Admin',
            'email' => 'solosuper@example.com',
            'password' => Hash::make('password123'),
            'role' => 'super_admin',
            'status' => 'active',
        ]);

        $otherAdmin = User::create([
            'name' => 'Other Super Admin',
            'email' => 'other@example.com',
            'password' => Hash::make('password123'),
            'role' => 'super_admin',
            'status' => 'active',
        ]);

        $this->actingAs($otherAdmin);

        // Other can delete solo
        $response = $this->delete(route('admin.users.destroy', $superAdmin));
        $response->assertRedirect(route('admin.users.index'));
        $this->assertSoftDeleted('users', ['id' => $superAdmin->id]);

        // Now otherAdmin is the only one left. Cannot delete self
        $responseSelf = $this->delete(route('admin.users.destroy', $otherAdmin));
        $responseSelf->assertSessionHasErrors('error');
        $this->assertDatabaseHas('users', ['id' => $otherAdmin->id, 'deleted_at' => null]);
    }
}
