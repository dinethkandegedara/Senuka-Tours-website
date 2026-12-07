<?php

namespace Tests\Feature;

use App\Mail\AdminVerificationCodeMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SecurityRecaptchaAndTwoStepTest extends TestCase
{
    use RefreshDatabase;

    private function createActiveAdmin(): User
    {
        return User::create([
            'name' => 'Security Admin',
            'email' => 'security@senukatours.lk',
            'password' => Hash::make('OldPassword123!'),
            'role' => 'super_admin',
            'status' => 'active',
        ]);
    }

    public function test_recaptcha_v2_blocks_missing_or_failed_tokens_and_accepts_valid_tokens(): void
    {
        config([
            'services.recaptcha.enabled' => true,
            'services.recaptcha.site_key' => 'test-site-key',
            'services.recaptcha.secret_key' => 'test-secret-key',
        ]);

        // 1. Missing token blocked on Contact Us form
        $this->post(route('contact.store'), [
            'name' => 'Test Visitor',
            'email' => 'visitor@example.com',
            'phone' => '+94 71 807 5933',
            'subject' => 'General Enquiry',
            'message' => 'Testing reCAPTCHA v2 enforcement on contact form.',
            'consent' => '1',
        ])->assertSessionHasErrors('g-recaptcha-response');

        // 2 & 3. Failed Google siteverify rejected, then valid Google siteverify passes
        Mail::fake();
        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::sequence()
                ->push(['success' => false], 200)
                ->push(['success' => true], 200),
        ]);

        $this->post(route('contact.store'), [
            'name' => 'Test Visitor',
            'email' => 'visitor@example.com',
            'phone' => '+94 71 807 5933',
            'subject' => 'General Enquiry',
            'message' => 'Testing failed Google reCAPTCHA response.',
            'consent' => '1',
            'g-recaptcha-response' => 'invalid-token',
        ])->assertSessionHasErrors('g-recaptcha-response');

        $this->post(route('contact.store'), [
            'name' => 'Test Visitor',
            'email' => 'visitor@example.com',
            'phone' => '+94 71 807 5933',
            'subject' => 'General Enquiry',
            'message' => 'Testing valid Google reCAPTCHA response.',
            'consent' => '1',
            'g-recaptcha-response' => 'valid-token',
        ])->assertRedirect(route('contact.index') . '#contact-form-section')
          ->assertSessionHas('contact_success');
    }

    public function test_admin_login_enforces_two_step_email_otp_verification(): void
    {
        Mail::fake();
        $admin = $this->createActiveAdmin();

        $capturedCode = null;
        Mail::assertNothingSent();

        // Step 1: Valid email + password redirects to 2-step verify screen and does NOT log in yet
        $this->post(route('admin.login.submit'), [
            'email' => $admin->email,
            'password' => 'OldPassword123!',
        ])->assertRedirect(route('admin.login.verify'));

        $this->assertGuest();

        Mail::assertSent(AdminVerificationCodeMail::class, function (AdminVerificationCodeMail $mail) use ($admin, &$capturedCode) {
            $capturedCode = $mail->code;
            return $mail->hasTo($admin->email) && strlen($mail->code) === 6;
        });

        $this->assertNotNull($capturedCode);

        // Wrong OTP is rejected
        $this->post(route('admin.login.verify.submit'), ['code' => '000000'])
            ->assertSessionHasErrors('code');
        $this->assertGuest();

        // Correct 6-digit OTP completes sign-in
        $this->post(route('admin.login.verify.submit'), ['code' => $capturedCode])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_forgot_password_two_step_email_otp_resets_password(): void
    {
        Mail::fake();
        $admin = $this->createActiveAdmin();

        $resetCode = null;

        // Step 1: Request 6-digit reset code
        $this->post(route('admin.password.forgot.submit'), [
            'email' => $admin->email,
        ])->assertRedirect(route('admin.password.reset.form'));

        Mail::assertSent(AdminVerificationCodeMail::class, function (AdminVerificationCodeMail $mail) use ($admin, &$resetCode) {
            $resetCode = $mail->code;
            return $mail->hasTo($admin->email) && strlen($mail->code) === 6;
        });

        // Step 2: Submit OTP + new password
        $this->post(route('admin.password.reset.submit'), [
            'email' => $admin->email,
            'code' => $resetCode,
            'password' => 'NewSecurePass456!',
            'password_confirmation' => 'NewSecurePass456!',
        ])->assertRedirect(route('admin.login'));

        $this->assertTrue(Hash::check('NewSecurePass456!', $admin->fresh()->password));
    }

    public function test_logged_in_admin_can_change_password_via_two_step_email_otp(): void
    {
        Mail::fake();
        $admin = $this->createActiveAdmin();

        $changeCode = null;

        // Step 1: Request OTP after verifying current password
        $this->actingAs($admin)
            ->post(route('admin.account.password.send-code'), [
                'current_password' => 'OldPassword123!',
            ])
            ->assertRedirect(route('admin.account.password'))
            ->assertSessionHas('success');

        Mail::assertSent(AdminVerificationCodeMail::class, function (AdminVerificationCodeMail $mail) use ($admin, &$changeCode) {
            $changeCode = $mail->code;
            return $mail->hasTo($admin->email) && strlen($mail->code) === 6;
        });

        // Step 2: Confirm OTP + set new password
        $this->actingAs($admin)
            ->put(route('admin.account.password.update'), [
                'current_password' => 'OldPassword123!',
                'code' => $changeCode,
                'password' => 'ChangedPass789!',
                'password_confirmation' => 'ChangedPass789!',
            ])
            ->assertRedirect(route('admin.account.password'))
            ->assertSessionHas('success');

        $this->assertTrue(Hash::check('ChangedPass789!', $admin->fresh()->password));
    }
}
