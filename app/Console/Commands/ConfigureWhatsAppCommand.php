<?php

namespace App\Console\Commands;

use App\Models\SystemSetting;
use Illuminate\Console\Command;

class ConfigureWhatsAppCommand extends Command
{
    protected $signature = 'whatsapp:configure
                            {--phone-id= : Meta WhatsApp Phone Number ID}
                            {--waba-id= : Meta WhatsApp Business Account ID}
                            {--template= : Approved Authentication OTP Template Name}
                            {--lang=en : Template Language Code (e.g. en, en_US)}
                            {--api-version=v21.0 : Meta Graph API Version}
                            {--token= : Permanent System User Access Token}';

    protected $description = 'Configure and encrypt Meta WhatsApp Cloud API OTP settings in SaaS System Settings';

    public function handle(): int
    {
        if ($this->option('phone-id') !== null) {
            SystemSetting::setValue('whatsapp_phone_number_id', trim((string) $this->option('phone-id')));
        }

        if ($this->option('waba-id') !== null) {
            SystemSetting::setValue('whatsapp_waba_id', trim((string) $this->option('waba-id')));
        }

        if ($this->option('template') !== null) {
            SystemSetting::setValue('whatsapp_otp_template_name', trim((string) $this->option('template')));
        }

        if ($this->option('lang') !== null) {
            SystemSetting::setValue('whatsapp_otp_template_lang', trim((string) $this->option('lang')));
        }

        if ($this->option('api-version') !== null) {
            SystemSetting::setValue('whatsapp_api_version', trim((string) $this->option('api-version')));
        }

        if ($this->option('token') !== null && trim((string) $this->option('token')) !== '') {
            SystemSetting::setValue('whatsapp_access_token', trim((string) $this->option('token')), true);
        }

        $this->info('Meta WhatsApp Cloud API settings encrypted and saved to system_settings!');
        return self::SUCCESS;
    }
}
