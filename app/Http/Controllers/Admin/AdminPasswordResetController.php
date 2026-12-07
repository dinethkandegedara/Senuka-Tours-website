<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminVerificationCode;
use App\Models\User;
use App\Rules\RecaptchaV2Rule;
use App\Services\AdminOtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AdminPasswordResetController extends Controller
{
    public function __construct(private AdminOtpService $otpService)
    {
    }

    public function showForgotForm(): View
    {
        return view('admin.auth.forgot-password');
    }

    /**
     * Step 1: Validate email + reCAPTCHA v2 and send a 6-digit password reset OTP if account is active.
     */
    public function sendResetCode(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email'],
            'g-recaptcha-response' => RecaptchaV2Rule::isEnabled() ? ['required', new RecaptchaV2Rule()] : ['nullable'],
        ], [
            'g-recaptcha-response.required' => 'Please complete the "I\'m not a robot" reCAPTCHA verification.',
        ]);

        $email = strtolower(trim($validated['email']));
        $user = User::whereRaw('LOWER(email) = ?', [$email])->first();

        if ($user && $user->isActive() && !$user->trashed()) {
            try {
                $this->otpService->issue($user, AdminVerificationCode::PURPOSE_PASSWORD_RESET, $request->ip());
            } catch (\Throwable $e) {
                Log::error('Failed to send admin password reset OTP: ' . $e->getMessage(), ['user_id' => $user->id]);
            }
        }

        $request->session()->put('pending_admin_reset_email', $email);

        return redirect()->route('admin.password.reset.form')
            ->with('info', 'If an active administrator account matches that email, a 6-digit verification code has been sent.');
    }

    /**
     * Step 2: Show 6-digit OTP + new password form.
     */
    public function showResetForm(Request $request): View
    {
        return view('admin.auth.reset-password', [
            'email' => old('email', $request->session()->get('pending_admin_reset_email', '')),
        ]);
    }

    /**
     * Step 2: Verify 6-digit email OTP and update password securely.
     */
    public function resetPassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email'],
            'code' => ['required', 'string', 'min:6', 'max:10'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        $email = strtolower(trim($validated['email']));
        $user = User::whereRaw('LOWER(email) = ?', [$email])->first();

        if (!$user || !$user->isActive() || $user->trashed()) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['code' => 'Invalid email address or verification code.']);
        }

        $result = $this->otpService->verify($user, AdminVerificationCode::PURPOSE_PASSWORD_RESET, (string) $validated['code']);
        if (!$result['ok']) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['code' => $result['error']]);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        // Invalidate existing database sessions for this admin
        if (Schema::hasTable('sessions')) {
            DB::table('sessions')->where('user_id', $user->id)->delete();
        }

        $request->session()->forget('pending_admin_reset_email');

        return redirect()->route('admin.login')
            ->with('info', 'Your password has been reset successfully. Please sign in with your new password.');
    }
}
