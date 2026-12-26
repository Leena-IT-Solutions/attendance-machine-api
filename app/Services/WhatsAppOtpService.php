<?php

namespace App\Services;

use App\Models\SystemSetting;
use App\Models\User;
use App\Models\WhatsappOtp;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class WhatsAppOtpService
{
    /**
     * Normalize an Indian mobile input to a clean 10-digit number (e.g. "9664588677").
     *
     * @throws ValidationException
     */
    public function normalizeIndianMobile(string $rawPhone): string
    {
        $digits = preg_replace('/\D+/', '', $rawPhone) ?? '';

        if (strlen($digits) === 12 && str_starts_with($digits, '91')) {
            $digits = substr($digits, 2);
        } elseif (strlen($digits) === 11 && str_starts_with($digits, '0')) {
            $digits = substr($digits, 1);
        }

        if (! preg_match('/^[6-9]\d{9}$/', $digits)) {
            throw ValidationException::withMessages([
                'phone' => ['Please enter a valid 10-digit Indian mobile number.'],
            ]);
        }

        return $digits;
    }

    /**
     * Find an existing user matching any common storage format of the 10-digit Indian mobile.
     */
    public function findUserByMobile(string $tenDigitMobile): ?User
    {
        return User::whereIn('phone', [
            $tenDigitMobile,
            '+91' . $tenDigitMobile,
            '91' . $tenDigitMobile,
            '0' . $tenDigitMobile,
        ])->first();
    }

    /**
     * Generate, store, and send a 6-digit OTP via Meta WhatsApp Cloud API.
     *
     * @return array{resend_in: int, dev_otp?: string}
     * @throws ValidationException
     */
    public function sendOtp(string $tenDigitMobile, bool $forceResend = false): array
    {
        $existing = WhatsappOtp::where('phone', $tenDigitMobile)->first();

        if ($existing && $existing->last_sent_at) {
            $elapsed = (int) abs(now()->diffInSeconds($existing->last_sent_at));
            if ($elapsed < 30 && ! app()->runningUnitTests()) {
                $wait = 30 - $elapsed;
                if (! $forceResend) {
                    return ['resend_in' => $wait];
                }
                throw ValidationException::withMessages([
                    'phone' => ["Please wait {$wait} seconds before requesting a new WhatsApp OTP."],
                ]);
            }
        }

        $otp = (string) random_int(100000, 999999);

        WhatsappOtp::updateOrCreate(
            ['phone' => $tenDigitMobile],
            [
                'otp_hash' => Hash::make($otp),
                'attempts' => 0,
                'expires_at' => now()->addMinutes(10),
                'last_sent_at' => now(),
                'verification_token_hash' => null,
                'verified_until' => null,
            ]
        );

        $this->dispatchWhatsAppMessage('91' . $tenDigitMobile, $otp);

        $creds = $this->resolveCredentials();
        $result = ['resend_in' => 30];
        if (app()->environment(['local', 'testing']) && empty($creds['access_token'])) {
            $result['dev_otp'] = $otp;
        }

        return $result;
    }

    /**
     * Verify a 6-digit OTP and issue a short-lived registration verification token.
     *
     * @throws ValidationException
     */
    public function verifyOtp(string $tenDigitMobile, string $otp): string
    {
        $record = WhatsappOtp::where('phone', $tenDigitMobile)->first();

        if (! $record || $record->expires_at->isPast()) {
            throw ValidationException::withMessages([
                'otp' => ['This OTP has expired. Please request a new code on WhatsApp.'],
            ]);
        }

        if ($record->attempts >= 5) {
            throw ValidationException::withMessages([
                'otp' => ['Too many invalid attempts. Please tap Resend OTP to get a new code.'],
            ]);
        }

        if (! Hash::check(trim($otp), $record->otp_hash)) {
            $record->increment('attempts');
            throw ValidationException::withMessages([
                'otp' => ['Invalid verification code. Please check your WhatsApp message and try again.'],
            ]);
        }

        $verificationToken = Str::random(64);

        $record->update([
            'verification_token_hash' => Hash::make($verificationToken),
            'verified_until' => now()->addMinutes(20),
        ]);

        return $verificationToken;
    }

    /**
     * Validate and consume the verification token during final registration.
     *
     * @throws ValidationException
     */
    public function consumeVerificationToken(string $tenDigitMobile, string $verificationToken): void
    {
        $record = WhatsappOtp::where('phone', $tenDigitMobile)->first();

        if (
            ! $record ||
            ! $record->verification_token_hash ||
            ! $record->verified_until ||
            $record->verified_until->isPast() ||
            ! Hash::check($verificationToken, $record->verification_token_hash)
        ) {
            throw ValidationException::withMessages([
                'phone' => ['WhatsApp mobile verification expired. Please verify your mobile number again.'],
            ]);
        }

        $record->delete();
    }

    /**
     * Resolve Meta WhatsApp Cloud API settings from SaaS Admin Settings DB first,
     * falling back to config/services.php (.env).
     *
     * @return array{phone_number_id: ?string, access_token: ?string, api_version: string, otp_template_name: ?string, otp_template_lang: string}
     */
    public function resolveCredentials(): array
    {
        return [
            'phone_number_id' => SystemSetting::getValue('whatsapp_phone_number_id', config('services.whatsapp.phone_number_id')),
            'waba_id' => SystemSetting::getValue('whatsapp_waba_id', config('services.whatsapp.waba_id')),
            'access_token' => SystemSetting::getValue('whatsapp_access_token', config('services.whatsapp.access_token')),
            'api_version' => (string) SystemSetting::getValue('whatsapp_api_version', config('services.whatsapp.api_version', 'v21.0')),
            'otp_template_name' => SystemSetting::getValue('whatsapp_otp_template_name', config('services.whatsapp.otp_template_name')),
            'otp_template_lang' => (string) SystemSetting::getValue('whatsapp_otp_template_lang', config('services.whatsapp.otp_template_lang', 'en')),
        ];
    }

    /**
     * Send a live test OTP directly to Meta WhatsApp Cloud API from the SaaS Admin Panel.
     *
     * @throws ValidationException
     */
    public function sendLiveTestMessage(string $rawIndianMobile): string
    {
        $tenDigits = $this->normalizeIndianMobile($rawIndianMobile);
        $creds = $this->resolveCredentials();

        if (empty($creds['phone_number_id']) || empty($creds['access_token'])) {
            throw ValidationException::withMessages([
                'test_phone' => ['Please save your Meta Phone Number ID and Access Token before sending a test message.'],
            ]);
        }

        $testOtp = (string) random_int(100000, 999999);
        $this->dispatchWhatsAppMessage('91' . $tenDigits, $testOtp, forceLive: true);

        return $testOtp;
    }

    /**
     * Dispatch the OTP to Meta WhatsApp Cloud API (Graph API).
     *
     * @throws ValidationException
     */
    protected function dispatchWhatsAppMessage(string $recipientWithCountryCode, string $otp, bool $forceLive = false): void
    {
        $creds = $this->resolveCredentials();
        $phoneNumberId = $creds['phone_number_id'];
        $accessToken = $creds['access_token'];
        $apiVersion = $creds['api_version'];
        $templateName = $creds['otp_template_name'];
        $templateLang = $creds['otp_template_lang'];

        if (empty($phoneNumberId) || empty($accessToken)) {
            if (! $forceLive && app()->environment(['local', 'testing'])) {
                Log::info("[WhatsApp OTP Dev Mode] Mobile: +{$recipientWithCountryCode} | OTP: {$otp}");
                return;
            }

            Log::error('Meta WhatsApp Cloud API credentials are not configured in SaaS Admin Settings.');
            throw ValidationException::withMessages([
                'phone' => ['WhatsApp OTP service is not configured yet. Please configure it in SaaS Admin Settings.'],
            ]);
        }

        $endpoint = "https://graph.facebook.com/{$apiVersion}/{$phoneNumberId}/messages";

        if (! empty($templateName)) {
            // 1. Try standard Meta Authentication Template (Body {{1}} + Copy-Code URL Button {{1}})
            $payloadWithButton = [
                'messaging_product' => 'whatsapp',
                'to' => $recipientWithCountryCode,
                'type' => 'template',
                'template' => [
                    'name' => $templateName,
                    'language' => ['code' => $templateLang],
                    'components' => [
                        [
                            'type' => 'body',
                            'parameters' => [
                                ['type' => 'text', 'text' => $otp],
                            ],
                        ],
                        [
                            'type' => 'button',
                            'sub_type' => 'url',
                            'index' => '0',
                            'parameters' => [
                                ['type' => 'text', 'text' => $otp],
                            ],
                        ],
                    ],
                ],
            ];

            $response = Http::withToken($accessToken)
                ->timeout(15)
                ->post($endpoint, $payloadWithButton);

            if ($response->successful()) {
                return;
            }

            // 2. Fallback: If template language is 'en' vs 'en_US' mismatch (code 132001), auto-retry alternate English locale
            $errorCode = $response->json('error.code');
            if ($errorCode === 132001 && in_array($templateLang, ['en', 'en_US'], true)) {
                $altLang = $templateLang === 'en' ? 'en_US' : 'en';
                $payloadAltLang = $payloadWithButton;
                $payloadAltLang['template']['language']['code'] = $altLang;
                $altResponse = Http::withToken($accessToken)
                    ->timeout(15)
                    ->post($endpoint, $payloadAltLang);

                if ($altResponse->successful()) {
                    return;
                }
                $response = $altResponse;
                $errorCode = $response->json('error.code');
            }

            // 3. Fallback: If template was created without a URL button component, retry body-only template
            if (in_array($errorCode, [132000, 132012, 132015, 132016, 100], true)) {
                $payloadBodyOnly = $payloadWithButton;
                $payloadBodyOnly['template']['components'] = [
                    [
                        'type' => 'body',
                        'parameters' => [
                            ['type' => 'text', 'text' => $otp],
                        ],
                    ],
                ];

                $retryResponse = Http::withToken($accessToken)
                    ->timeout(15)
                    ->post($endpoint, $payloadBodyOnly);

                if ($retryResponse->successful()) {
                    return;
                }
                $response = $retryResponse;
            }
        } else {
            // Direct WhatsApp text message when no template name is configured
            $appName = config('app.name', 'Attendance Machine');
            $response = Http::withToken($accessToken)
                ->timeout(15)
                ->post($endpoint, [
                    'messaging_product' => 'whatsapp',
                    'recipient_type' => 'individual',
                    'to' => $recipientWithCountryCode,
                    'type' => 'text',
                    'text' => [
                        'preview_url' => false,
                        'body' => "Your {$appName} verification code is *{$otp}*. Valid for 10 minutes. Do not share this code with anyone.",
                    ],
                ]);

            if ($response->successful()) {
                return;
            }
        }

        $metaError = $response->json('error.message') ?? $response->body();
        Log::error("Meta WhatsApp Cloud API error ({$response->status()}): {$metaError}");

        if ($forceLive) {
            throw ValidationException::withMessages([
                'test_phone' => ["Meta API Error ({$response->status()}): {$metaError}"],
            ]);
        }

        throw ValidationException::withMessages([
            'phone' => ['Unable to send WhatsApp OTP right now. Please check your WhatsApp number and try again.'],
        ]);
    }
}
