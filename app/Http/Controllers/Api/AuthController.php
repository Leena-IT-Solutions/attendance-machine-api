<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\WhatsAppOtpService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function checkMobile(Request $request, WhatsAppOtpService $otpService)
    {
        $request->validate([
            'phone' => 'required|string',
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

    public function sendOtp(Request $request, WhatsAppOtpService $otpService)
    {
        $request->validate([
            'phone' => 'required|string',
        ]);

        $phone = $otpService->normalizeIndianMobile($request->input('phone'));

        if ($otpService->findUserByMobile($phone)) {
            throw ValidationException::withMessages([
                'phone' => ['An account already exists with this mobile number. Please sign in with your password.'],
            ]);
        }

        $otpMeta = $otpService->sendOtp($phone, true);

        return response()->json(array_merge([
            'otp_sent' => true,
            'phone' => $phone,
        ], $otpMeta));
    }

    public function verifyOtp(Request $request, WhatsAppOtpService $otpService)
    {
        $request->validate([
            'phone' => 'required|string',
            'otp' => 'required|string|size:6',
        ]);

        $phone = $otpService->normalizeIndianMobile($request->input('phone'));
        $verificationToken = $otpService->verifyOtp($phone, $request->input('otp'));

        return response()->json([
            'verified' => true,
            'phone' => $phone,
            'verification_token' => $verificationToken,
        ]);
    }

    public function completeMobileRegistration(Request $request, WhatsAppOtpService $otpService)
    {
        $request->validate([
            'phone' => 'required|string',
            'verification_token' => 'required|string',
            'name' => 'required|string|max:255',
            'email' => 'required|string|lowercase|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
            'device_name' => 'required|string',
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
        if (in_array(strtolower($request->email), $adminEmails, true)) {
            $role = 'admin';
        }

        $user = User::create([
            'name' => trim($request->name),
            'email' => strtolower(trim($request->email)),
            'phone' => $phone,
            'password' => Hash::make($request->password),
            'role' => $role,
        ]);

        event(new Registered($user));

        $token = $user->createToken($request->device_name)->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => $user,
        ]);
    }

    public function sendForgotPasswordOtp(Request $request, WhatsAppOtpService $otpService)
    {
        $request->validate([
            'phone' => 'required|string',
            'resend' => 'nullable|boolean',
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

    public function resetPasswordWithOtp(Request $request, WhatsAppOtpService $otpService)
    {
        $request->validate([
            'phone' => 'required|string',
            'verification_token' => 'required|string',
            'password' => 'required|string|min:8',
            'device_name' => 'required|string',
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

        $token = $user->createToken($request->input('device_name'))->plainTextToken;

        return response()->json([
            'message' => 'Password updated successfully.',
            'token' => $token,
            'user' => $user,
        ]);
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'nullable|string|max:20|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'device_name' => 'required',
        ]);

        $role = 'user';
        $adminEmails = ['sandeep198558@yahoo.com', 'leenaadam28@gmail.com'];
        if (in_array($request->email, $adminEmails)) {
            $role = 'admin';
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => $role,
        ]);

        event(new Registered($user));

        $token = $user->createToken($request->device_name)->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => $user,
        ]);
    }

    public function forgotPassword(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
            ? response()->json(['message' => __($status)])
            : response()->json(['message' => __($status)], 422);
    }

    public function login(Request $request, WhatsAppOtpService $otpService)
    {
        $request->validate([
            'email' => 'required|string',
            'password' => 'required',
            'device_name' => 'required',
        ]);

        $identifier = trim($request->email);
        $user = null;

        if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
            $user = User::where('email', strtolower($identifier))->first();
        } else {
            try {
                $normalizedPhone = $otpService->normalizeIndianMobile($identifier);
                $user = $otpService->findUserByMobile($normalizedPhone);
            } catch (ValidationException) {
                $user = User::where('phone', $identifier)->first();
            }
        }

        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Incorrect password. Please try again.'],
            ]);
        }

        return response()->json([
            'token' => $user->createToken($request->device_name)->plainTextToken,
            'user' => $user,
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out successfully']);
    }

    public function me(Request $request)
    {
        return response()->json($request->user());
    }
}
