<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Models\WhatsappOtp;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WhatsAppOtpAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_existing_mobile_prompts_for_password_and_logs_in_via_api(): void
    {
        $user = User::factory()->create([
            'name' => 'Sandeep Rathod',
            'phone' => '9664588677',
            'password' => Hash::make('secret123'),
        ]);

        // 1. Check existing mobile -> returns exists: true without sending OTP
        $checkResponse = $this->postJson('/api/auth/check-mobile', [
            'phone' => '9664588677',
        ]);

        $checkResponse->assertOk()
            ->assertJson([
                'exists' => true,
                'phone' => '9664588677',
                'first_name' => 'Sandeep',
            ]);

        $this->assertDatabaseCount('whatsapp_otps', 0);

        // 2. Login with mobile + password
        $loginResponse = $this->postJson('/api/login', [
            'email' => '9664588677',
            'password' => 'secret123',
            'device_name' => 'mobile_app',
        ]);

        $loginResponse->assertOk()
            ->assertJsonPath('user.id', $user->id)
            ->assertJsonStructure(['token', 'user']);
    }

    public function test_new_mobile_sends_meta_whatsapp_otp_verifies_and_completes_registration(): void
    {
        config([
            'services.whatsapp.phone_number_id' => '123456789012345',
            'services.whatsapp.access_token' => 'test-meta-token',
            'services.whatsapp.api_version' => 'v21.0',
            'services.whatsapp.otp_template_name' => 'auth_otp',
            'services.whatsapp.otp_template_lang' => 'en_US',
        ]);

        $capturedOtp = null;

        Http::fake(function ($request) use (&$capturedOtp) {
            if (str_contains($request->url(), 'graph.facebook.com/v21.0/123456789012345/messages')) {
                $capturedOtp = $request['template']['components'][0]['parameters'][0]['text'] ?? null;
                return Http::response(['messages' => [['id' => 'wamid.test']]], 200);
            }
            return Http::response([], 404);
        });

        // 1. Check unregistered mobile -> triggers Meta WhatsApp Cloud API OTP
        $checkResponse = $this->postJson('/api/auth/check-mobile', [
            'phone' => '9876543210',
        ]);

        $checkResponse->assertOk()
            ->assertJson([
                'exists' => false,
                'phone' => '9876543210',
                'otp_sent' => true,
            ]);

        $this->assertNotNull($capturedOtp);
        $this->assertEquals(6, strlen($capturedOtp));

        // 2. Verify WhatsApp OTP -> returns verification_token
        $verifyResponse = $this->postJson('/api/auth/verify-otp', [
            'phone' => '9876543210',
            'otp' => $capturedOtp,
        ]);

        $verifyResponse->assertOk()
            ->assertJson(['verified' => true])
            ->assertJsonStructure(['verification_token']);

        $verificationToken = $verifyResponse->json('verification_token');

        // 3. Complete profile (Name, Email, Password) -> creates user & returns Sanctum token
        $registerResponse = $this->postJson('/api/auth/complete-registration', [
            'phone' => '9876543210',
            'verification_token' => $verificationToken,
            'name' => 'New Client Org',
            'email' => 'newclient@example.com',
            'password' => 'password123',
            'device_name' => 'mobile_app',
        ]);

        $registerResponse->assertOk()
            ->assertJsonPath('user.phone', '9876543210')
            ->assertJsonPath('user.email', 'newclient@example.com')
            ->assertJsonPath('user.role', 'user')
            ->assertJsonStructure(['token', 'user']);

        // Consumed OTP row is cleaned up
        $this->assertDatabaseMissing('whatsapp_otps', ['phone' => '9876543210']);
    }

    public function test_web_unified_mobile_flow_registers_and_authenticates_session(): void
    {
        // Local dev mode without Meta token returns dev_otp in testing environment
        config([
            'services.whatsapp.phone_number_id' => null,
            'services.whatsapp.access_token' => null,
        ]);

        $check = $this->postJson('/auth/mobile/check', ['phone' => '9123456789']);
        $check->assertOk()->assertJson(['exists' => false, 'otp_sent' => true]);

        $otp = $check->json('dev_otp');
        $this->assertNotNull($otp);

        $verify = $this->postJson('/auth/mobile/verify-otp', [
            'phone' => '9123456789',
            'otp' => $otp,
        ]);
        $verify->assertOk();

        $complete = $this->postJson('/auth/mobile/register', [
            'phone' => '9123456789',
            'verification_token' => $verify->json('verification_token'),
            'name' => 'Web SaaS User',
            'email' => 'websaas@example.com',
            'password' => 'password123',
        ]);

        $complete->assertOk()->assertJson(['success' => true]);
        $this->assertAuthenticated();
    }

    public function test_saas_admin_can_configure_encrypted_whatsapp_settings_and_send_test_otp(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $normalUser = User::factory()->create(['role' => 'user']);

        // Non-admin cannot view SaaS Settings
        $this->actingAs($normalUser)
            ->get(route('admin.settings.index'))
            ->assertRedirect(route('user.dashboard'));

        // Admin views SaaS Settings
        $this->actingAs($admin)
            ->get(route('admin.settings.index'))
            ->assertOk()
            ->assertSee('Meta WhatsApp Cloud API');

        // Admin saves Meta WhatsApp Cloud API settings
        $this->actingAs($admin)
            ->patch(route('admin.settings.whatsapp.update'), [
                'whatsapp_phone_number_id' => '998877665544332',
                'whatsapp_access_token' => 'EAAGSecretPermanentToken9876',
                'whatsapp_api_version' => 'v21.0',
                'whatsapp_otp_template_name' => 'saas_otp_auth',
                'whatsapp_otp_template_lang' => 'en_US',
            ])
            ->assertRedirect(route('admin.settings.index'));

        // Verify token is stored encrypted in DB (not plain text)
        $rawRow = \App\Models\SystemSetting::where('key', 'whatsapp_access_token')->first();
        $this->assertNotNull($rawRow);
        $this->assertTrue($rawRow->is_encrypted);
        $this->assertNotEquals('EAAGSecretPermanentToken9876', $rawRow->value);
        $this->assertEquals('EAAGSecretPermanentToken9876', \App\Models\SystemSetting::getValue('whatsapp_access_token'));

        // Updating template name without re-entering token preserves saved encrypted token
        $this->actingAs($admin)
            ->patch(route('admin.settings.whatsapp.update'), [
                'whatsapp_phone_number_id' => '998877665544332',
                'whatsapp_access_token' => '',
                'whatsapp_api_version' => 'v21.0',
                'whatsapp_otp_template_name' => 'updated_otp_template',
                'whatsapp_otp_template_lang' => 'en_US',
            ])
            ->assertRedirect(route('admin.settings.index'));

        $this->assertEquals('EAAGSecretPermanentToken9876', \App\Models\SystemSetting::getValue('whatsapp_access_token'));

        // Live Test OTP uses DB-configured credentials
        Http::fake([
            'https://graph.facebook.com/v21.0/998877665544332/messages' => Http::response([
                'messages' => [['id' => 'wamid.admin_test']],
            ], 200),
        ]);

        $this->actingAs($admin)
            ->post(route('admin.settings.whatsapp.test'), [
                'test_phone' => '9664588677',
            ])
            ->assertRedirect(route('admin.settings.index'))
            ->assertSessionHas('test_success');

        Http::assertSent(function ($request) {
            return $request->url() === 'https://graph.facebook.com/v21.0/998877665544332/messages'
                && $request->hasHeader('Authorization', 'Bearer EAAGSecretPermanentToken9876')
                && ($request['template']['name'] ?? null) === 'updated_otp_template'
                && ($request['to'] ?? null) === '919664588677';
        });
    }

    public function test_forgot_password_resets_password_via_whatsapp_otp_and_logs_in(): void
    {
        config([
            'services.whatsapp.phone_number_id' => '1235536072981098',
            'services.whatsapp.access_token' => 'test-meta-token',
            'services.whatsapp.api_version' => 'v21.0',
            'services.whatsapp.otp_template_name' => 'otp_turf_booking',
            'services.whatsapp.otp_template_lang' => 'en',
        ]);

        $user = User::factory()->create([
            'phone' => '9664588677',
            'password' => Hash::make('old-password-123'),
        ]);

        $capturedOtp = null;
        Http::fake(function ($request) use (&$capturedOtp) {
            $capturedOtp = $request['template']['components'][0]['parameters'][0]['text'] ?? null;
            return Http::response(['messages' => [['id' => 'wamid.reset']]], 200);
        });

        // 1. Send Forgot Password OTP
        $sendRes = $this->postJson('/api/auth/forgot-password/send-otp', [
            'phone' => '9664588677',
        ]);
        $sendRes->assertOk()->assertJson(['otp_sent' => true, 'phone' => '9664588677']);
        $this->assertNotNull($capturedOtp);

        // 2. Verify OTP
        $verifyRes = $this->postJson('/api/auth/verify-otp', [
            'phone' => '9664588677',
            'otp' => $capturedOtp,
        ]);
        $verifyRes->assertOk();

        // 3. Reset password & receive Sanctum login token
        $resetRes = $this->postJson('/api/auth/forgot-password/reset', [
            'phone' => '9664588677',
            'verification_token' => $verifyRes->json('verification_token'),
            'password' => 'brandNewPassword99',
            'device_name' => 'mobile_app',
        ]);

        $resetRes->assertOk()->assertJsonStructure(['token', 'user']);

        $user->refresh();
        $this->assertTrue(Hash::check('brandNewPassword99', $user->password));
    }
}
