<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminVerificationCode;
use App\Models\User;
use App\Rules\RecaptchaV2Rule;
use App\Services\AdminOtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminAuthController extends Controller
{
    public function __construct(private AdminOtpService $otpService)
    {
    }

    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    /**
     * Step 1: Validate credentials + reCAPTCHA v2, then send 6-digit email OTP.
     */
    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
            'g-recaptcha-response' => RecaptchaV2Rule::isEnabled() ? ['required', new RecaptchaV2Rule()] : ['nullable'],
        ], [
            'g-recaptcha-response.required' => 'Please complete the "I\'m not a robot" reCAPTCHA verification.',
        ]);

        $this->ensureIsNotRateLimited($request);

        $remember = $request->boolean('remember');
        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password) || !$user->isActive() || $user->trashed()) {
            RateLimiter::hit($this->throttleKey($request));

            throw ValidationException::withMessages([
                'email' => __('These credentials do not match our records or the account is inactive.'),
            ]);
        }

        RateLimiter::clear($this->throttleKey($request));

        // If 2-step email verification is enabled (default: true), issue OTP before completing login
        if (config('services.admin_2fa.enabled', true)) {
            try {
                $this->otpService->issue($user, AdminVerificationCode::PURPOSE_LOGIN, $request->ip());
            } catch (\Throwable $e) {
                Log::error('Failed to send admin login 2FA email: ' . $e->getMessage(), ['user_id' => $user->id]);

                return back()
                    ->withInput($request->only('email'))
                    ->withErrors(['email' => 'Could not send verification email right now. Please check SMTP configuration and try again.']);
            }

            $request->session()->put([
                'pending_admin_2fa_user_id' => $user->id,
                'pending_admin_2fa_remember' => $remember,
                'pending_admin_2fa_sent_at' => now()->timestamp,
            ]);

            return redirect()->route('admin.login.verify')
                ->with('info', 'A 6-digit verification code has been sent to your administrator email.');
        }

        return $this->completeLogin($request, $user, $remember);
    }

    /**
     * Step 2: Show 6-digit email OTP verification screen.
     */
    public function showVerifyForm(Request $request): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        $userId = $request->session()->get('pending_admin_2fa_user_id');
        $user = $userId ? User::find($userId) : null;

        if (!$user || !$user->isActive() || $user->trashed()) {
            $request->session()->forget(['pending_admin_2fa_user_id', 'pending_admin_2fa_remember', 'pending_admin_2fa_sent_at']);
            return redirect()->route('admin.login')
                ->with('warning', 'Your verification session has expired. Please sign in again.');
        }

        return view('admin.auth.verify-2fa', [
            'maskedEmail' => $this->maskEmail($user->email),
        ]);
    }

    /**
     * Step 2: Verify the 6-digit email OTP and complete sign-in.
     */
    public function verifyCode(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'string', 'min:6', 'max:10'],
        ], [
            'code.required' => 'Please enter the 6-digit verification code sent to your email.',
        ]);

        $userId = $request->session()->get('pending_admin_2fa_user_id');
        $remember = (bool) $request->session()->get('pending_admin_2fa_remember', false);
        $user = $userId ? User::find($userId) : null;

        if (!$user || !$user->isActive() || $user->trashed()) {
            $request->session()->forget(['pending_admin_2fa_user_id', 'pending_admin_2fa_remember', 'pending_admin_2fa_sent_at']);
            return redirect()->route('admin.login')
                ->with('warning', 'Your verification session has expired. Please sign in again.');
        }

        $result = $this->otpService->verify($user, AdminVerificationCode::PURPOSE_LOGIN, (string) $request->input('code'));

        if (!$result['ok']) {
            return back()->withErrors(['code' => $result['error']]);
        }

        $request->session()->forget(['pending_admin_2fa_user_id', 'pending_admin_2fa_remember', 'pending_admin_2fa_sent_at']);

        return $this->completeLogin($request, $user, $remember);
    }

    /**
     * Resend 2-step login OTP with a 60-second cooldown.
     */
    public function resendCode(Request $request): RedirectResponse
    {
        $userId = $request->session()->get('pending_admin_2fa_user_id');
        $user = $userId ? User::find($userId) : null;

        if (!$user || !$user->isActive() || $user->trashed()) {
            return redirect()->route('admin.login')
                ->with('warning', 'Your verification session has expired. Please sign in again.');
        }

        $lastSent = (int) $request->session()->get('pending_admin_2fa_sent_at', 0);
        if (now()->timestamp - $lastSent < 60) {
            $wait = 60 - (now()->timestamp - $lastSent);
            return back()->with('warning', "Please wait {$wait} seconds before requesting a new code.");
        }

        try {
            $this->otpService->issue($user, AdminVerificationCode::PURPOSE_LOGIN, $request->ip());
            $request->session()->put('pending_admin_2fa_sent_at', now()->timestamp);
        } catch (\Throwable $e) {
            Log::error('Failed to resend admin login 2FA email: ' . $e->getMessage(), ['user_id' => $user->id]);
            return back()->withErrors(['code' => 'Could not resend verification email right now. Please try again.']);
        }

        return back()->with('info', 'A fresh 6-digit verification code has been sent to your email.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('info', 'You have been securely logged out.');
    }

    private function completeLogin(Request $request, User $user, bool $remember): RedirectResponse
    {
        Auth::login($user, $remember);
        $request->session()->regenerate();

        $user->update(['last_login_at' => now()]);

        return redirect()->intended(route('admin.dashboard'))
            ->with('success', "Welcome back, {$user->name}!");
    }

    private function maskEmail(string $email): string
    {
        [$local, $domain] = array_pad(explode('@', $email, 2), 2, '');
        $visible = substr($local, 0, min(2, strlen($local)));

        return $visible . str_repeat('*', max(3, strlen($local) - strlen($visible))) . '@' . $domain;
    }

    protected function ensureIsNotRateLimited(Request $request): void
    {
        $throttleKey = $this->throttleKey($request);

        if (!RateLimiter::tooManyAttempts($throttleKey, 5)) {
            return;
        }

        $seconds = RateLimiter::availableIn($throttleKey);

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    protected function throttleKey(Request $request): string
    {
        return Str::transliterate(Str::lower($request->input('email')) . '|' . $request->ip());
    }
}
