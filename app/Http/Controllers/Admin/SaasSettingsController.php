<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use App\Services\WhatsAppOtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SaasSettingsController extends Controller
{
    public function index(WhatsAppOtpService $otpService): View
    {
        $creds = $otpService->resolveCredentials();
        $rawToken = $creds['access_token'] ?? '';
        $hasToken = ! empty($rawToken);

        $maskedToken = '';
        if ($hasToken) {
            $len = strlen($rawToken);
            $maskedToken = $len > 12
                ? substr($rawToken, 0, 6) . str_repeat('•', 16) . substr($rawToken, -4)
                : str_repeat('•', 12);
        }

        $isConfigured = ! empty($creds['phone_number_id']) && $hasToken;

        return view('admin.settings', [
            'phoneNumberId' => $creds['phone_number_id'] ?? '',
            'wabaId' => $creds['waba_id'] ?? '',
            'hasAccessToken' => $hasToken,
            'maskedToken' => $maskedToken,
            'apiVersion' => $creds['api_version'] ?: 'v21.0',
            'templateName' => $creds['otp_template_name'] ?? '',
            'templateLang' => $creds['otp_template_lang'] ?: 'en',
            'isConfigured' => $isConfigured,
        ]);
    }

    public function updateWhatsApp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'whatsapp_phone_number_id' => ['nullable', 'string', 'max:100'],
            'whatsapp_waba_id' => ['nullable', 'string', 'max:100'],
            'whatsapp_access_token' => ['nullable', 'string', 'max:2048'],
            'whatsapp_api_version' => ['required', 'string', 'regex:/^v\d+\.\d+$/'],
            'whatsapp_otp_template_name' => ['nullable', 'string', 'max:120'],
            'whatsapp_otp_template_lang' => ['required', 'string', 'max:20'],
            'clear_access_token' => ['nullable', 'boolean'],
        ], [
            'whatsapp_api_version.regex' => 'API Version must look like v21.0 or v22.0.',
        ]);

        SystemSetting::setValue(
            'whatsapp_phone_number_id',
            trim((string) ($validated['whatsapp_phone_number_id'] ?? ''))
        );

        SystemSetting::setValue(
            'whatsapp_waba_id',
            trim((string) ($validated['whatsapp_waba_id'] ?? ''))
        );

        SystemSetting::setValue(
            'whatsapp_api_version',
            trim($validated['whatsapp_api_version'])
        );

        SystemSetting::setValue(
            'whatsapp_otp_template_name',
            trim((string) ($validated['whatsapp_otp_template_name'] ?? ''))
        );

        SystemSetting::setValue(
            'whatsapp_otp_template_lang',
            trim($validated['whatsapp_otp_template_lang'])
        );

        if ($request->boolean('clear_access_token')) {
            SystemSetting::setValue('whatsapp_access_token', null, false);
        } elseif ($request->filled('whatsapp_access_token')) {
            SystemSetting::setValue(
                'whatsapp_access_token',
                trim((string) $validated['whatsapp_access_token']),
                true
            );
        }

        return redirect()
            ->route('admin.settings.index')
            ->with('status', 'Meta WhatsApp Cloud API settings saved successfully.');
    }

    public function testWhatsApp(Request $request, WhatsAppOtpService $otpService): RedirectResponse
    {
        $request->validate([
            'test_phone' => ['required', 'string'],
        ]);

        $otp = $otpService->sendLiveTestMessage($request->input('test_phone'));
        $normalized = $otpService->normalizeIndianMobile($request->input('test_phone'));

        return redirect()
            ->route('admin.settings.index')
            ->with('test_success', "Test WhatsApp OTP ({$otp}) dispatched to +91 {$normalized} via Meta Cloud API!");
    }
}
