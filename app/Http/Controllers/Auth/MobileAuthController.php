<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\WhatsAppOtpService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class MobileAuthController extends Controller
{
    public function checkMobile(Request $request, WhatsAppOtpService $otpService): JsonResponse
    {
        $request->validate([
            'phone' => ['required', 'string'],
        ]);

        $phone = $otpService->normalizeIndianMobile($request->input('phone'));
        $user = $otpService->findUserByMobile($phone);

        if ($user) {
            $firstName = explode(' ', trim($user->name))[0] ?? '';
            return response()->json([
                'exists' => true,
                'phone' => $phone,
                'first_name' => $firstName,
            ]);
        }

        $otpMeta = $otpService->sendOtp($phone, false);

        return response()->json(array_merge([
            'exists' => false,
            'phone' => $phone,
            'otp_sent' => true,
        ], $otpMeta));
    }

    public function sendOtp(Request $request, WhatsAppOtpService $otpService): JsonResponse
    {
        $request->validate([
            'phone' => ['required', 'string'],
        ]);

        $phone = $otpService->normalizeIndianMobile($request->input('phone'));

        if ($otpService->findUserByMobile($phone)) {
            throw ValidationException::withMessages([
                'phone' => ['An account already exists with this mobile number.'],
            ]);
        }

        $otpMeta = $otpService->sendOtp($phone, true);

        return response()->json(array_merge([
            'otp_sent' => true,
            'phone' => $phone,
        ], $otpMeta));
    }

    public function verifyOtp(Request $request, WhatsAppOtpService $otpService): JsonResponse
    {
        $request->validate([
            'phone' => ['required', 'string'],
            'otp' => ['required', 'string', 'size:6'],
        ]);

        $phone = $otpService->normalizeIndianMobile($request->input('phone'));
        $verificationToken = $otpService->verifyOtp($phone, $request->input('otp'));

        return response()->json([
            'verified' => true,
            'phone' => $phone,
            'verification_token' => $verificationToken,
        ]);
    }

    public function loginWithMobile(Request $request, WhatsAppOtpService $otpService): JsonResponse
    {
        $request->validate([
            'phone' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $phone = $otpService->normalizeIndianMobile($request->input('phone'));
        $throttleKey = 'mobile-login:' . $phone . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            throw ValidationException::withMessages([
                'password' => [trans('auth.throttle', [
                    'seconds' => $seconds,
                    'minutes' => ceil($seconds / 60),
                ])],
            ]);
        }

        $user = $otpService->findUserByMobile($phone);

        if (! $user || ! Hash::check($request->input('password'), $user->password)) {
            RateLimiter::hit($throttleKey);
            throw ValidationException::withMessages([
                'password' => ['Incorrect password. Please try again.'],
            ]);
        }

        RateLimiter::clear($throttleKey);

        $role = strtolower(trim($user->role ?? ''));
        if (empty($role) || in_array($role, ['client', 'company'], true)) {
            $user->update(['role' => 'user']);
        } elseif ($role === 'super_admin') {
            $user->update(['role' => 'admin']);
        }

        Auth::login($user, $request->boolean('remember', true));
        $request->session()->regenerate();

        return response()->json([
            'success' => true,
            'redirect' => route('dashboard', absolute: false),
        ]);
    }

    public function completeRegistration(Request $request, WhatsAppOtpService $otpService): JsonResponse
    {
        $request->validate([
            'phone' => ['required', 'string'],
            'verification_token' => ['required', 'string'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $phone = $otpService->normalizeIndianMobile($request->input('phone'));

        if ($otpService->findUserByMobile($phone)) {
            throw ValidationException::withMessages([
                'phone' => ['This mobile number is already registered.'],
            ]);
        }

        $otpService->consumeVerificationToken($phone, $request->input('verification_token'));

        $role = 'user';
        $adminEmails = ['sandeep198558@yahoo.com', 'leenaadam28@gmail.com'];
        if (in_array(strtolower($request->input('email')), $adminEmails, true)) {
            $role = 'admin';
        }

        $user = User::create([
            'name' => trim($request->input('name')),
            'email' => strtolower(trim($request->input('email'))),
            'phone' => $phone,
            'password' => Hash::make($request->input('password')),
            'role' => $role,
        ]);

        event(new Registered($user));

        Auth::login($user, true);
        $request->session()->regenerate();

        return response()->json([
            'success' => true,
            'redirect' => route('dashboard', absolute: false),
        ]);
    }

    public function sendForgotPasswordOtp(Request $request, WhatsAppOtpService $otpService): JsonResponse
    {
        $request->validate([
            'phone' => ['required', 'string'],
            'resend' => ['nullable', 'boolean'],
        ]);

        $phone = $otpService->normalizeIndianMobile($request->input('phone'));
        $user = $otpService->findUserByMobile($phone);

        if (! $user) {
            throw ValidationException::withMessages([
                'phone' => ['No account found with this mobile number.'],
            ]);
        }

        $otpMeta = $otpService->sendOtp($phone, $request->boolean('resend', false));

        return response()->json(array_merge([
            'otp_sent' => true,
            'phone' => $phone,
        ], $otpMeta));
    }

    public function resetPasswordWithOtp(Request $request, WhatsAppOtpService $otpService): JsonResponse
    {
        $request->validate([
            'phone' => ['required', 'string'],
            'verification_token' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $phone = $otpService->normalizeIndianMobile($request->input('phone'));
        $user = $otpService->findUserByMobile($phone);

        if (! $user) {
            throw ValidationException::withMessages([
                'phone' => ['No account found with this mobile number.'],
            ]);
        }

        $otpService->consumeVerificationToken($phone, $request->input('verification_token'));

        $user->update([
            'password' => Hash::make($request->input('password')),
        ]);

        $role = strtolower(trim($user->role ?? ''));
        if (empty($role) || in_array($role, ['client', 'company'], true)) {
            $user->update(['role' => 'user']);
        } elseif ($role === 'super_admin') {
            $user->update(['role' => 'admin']);
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return response()->json([
            'success' => true,
            'redirect' => route('dashboard', absolute: false),
        ]);
    }
}
