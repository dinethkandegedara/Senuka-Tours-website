<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminVerificationCode;
use App\Services\AdminOtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AccountPasswordController extends Controller
{
    public function __construct(private AdminOtpService $otpService)
    {
    }

    public function edit(Request $request): View
    {
        return view('admin.account.password', [
            'user' => Auth::user(),
            'codeSent' => (bool) $request->session()->get('account_pwd_otp_sent', false),
        ]);
    }

    /**
     * Step 1 (Logged-in): Verify current password and send 6-digit confirmation OTP to the admin's email.
     */
    public function sendCode(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'string'],
        ]);

        $user = Auth::user();
        if (!Hash::check($request->input('current_password'), $user->password)) {
            return back()->withErrors(['current_password' => 'Your current password is incorrect.']);
        }

        try {
            $this->otpService->issue($user, AdminVerificationCode::PURPOSE_ACCOUNT_PASSWORD_CHANGE, $request->ip());
        } catch (\Throwable $e) {
            Log::error('Failed to send logged-in password change OTP: ' . $e->getMessage(), ['user_id' => $user->id]);
            return back()->withErrors(['current_password' => 'Could not send verification email right now. Please check SMTP settings.']);
        }

        $request->session()->put('account_pwd_otp_sent', true);

        return redirect()->route('admin.account.password')
            ->with('success', "A 6-digit verification code has been sent to {$user->email}. Enter it below with your new password.");
    }

    /**
     * Step 2 (Logged-in): Verify 6-digit email OTP + current password and update the admin's password.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'code' => ['required', 'string', 'min:6', 'max:10'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        $user = Auth::user();

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Your current password is incorrect.']);
        }

        $result = $this->otpService->verify($user, AdminVerificationCode::PURPOSE_ACCOUNT_PASSWORD_CHANGE, (string) $validated['code']);
        if (!$result['ok']) {
            return back()->withErrors(['code' => $result['error']]);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        $request->session()->forget('account_pwd_otp_sent');

        return redirect()->route('admin.account.password')
            ->with('success', 'Your administrator password has been updated securely.');
    }
}
