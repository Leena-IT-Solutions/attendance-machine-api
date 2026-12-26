<x-app-layout>
    <x-slot name="header">
        SaaS Settings
    </x-slot>

    <div class="space-y-8 pb-20">
        @if (session('status'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-6 py-4 rounded-2xl flex items-center gap-3 shadow-sm">
                <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 shrink-0"></i>
                <span class="text-sm font-bold">{{ session('status') }}</span>
            </div>
        @endif

        @if (session('test_success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-6 py-4 rounded-2xl flex items-center gap-3 shadow-sm">
                <i data-lucide="send" class="w-5 h-5 text-emerald-600 shrink-0"></i>
                <span class="text-sm font-bold">{{ session('test_success') }}</span>
            </div>
        @endif

        <!-- Top Connection Status Banner -->
        <div class="bg-white p-6 sm:p-8 rounded-[2.2rem] border border-slate-100 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center shrink-0 {{ $isConfigured ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}">
                    <i data-lucide="message-circle" class="w-7 h-7"></i>
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h2 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">Meta WhatsApp Cloud API (OTP Gateway)</h2>
                        @if ($isConfigured)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-black uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                Active
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-black uppercase tracking-wider bg-amber-50 text-amber-700 border border-amber-200">
                                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                Setup Needed
                            </span>
                        @endif
                    </div>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">
                        Powers instant 6-digit WhatsApp OTP verification for new sign-ups across the Mobile App &amp; Web Portal.
                    </p>
                </div>
            </div>
        </div>

        <!-- Main Responsive Grid -->
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-8 items-start">
            <!-- Left 2 Columns: Meta WhatsApp Credentials Form -->
            <div class="xl:col-span-2 bg-white p-6 sm:p-10 rounded-[2.5rem] border border-slate-100 shadow-sm">
                <div class="flex items-center gap-3 pb-6 mb-8 border-b border-slate-100">
                    <div class="w-10 h-10 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center">
                        <i data-lucide="key-round" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-base sm:text-lg font-black text-slate-900 tracking-tight">API Credentials &amp; OTP Template</h3>
                        <p class="text-xs text-slate-400 font-semibold">Tokens are encrypted at rest using AES-256</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.settings.whatsapp.update') }}" x-data="{ showToken: false, replaceToken: {{ $hasAccessToken ? 'false' : 'true' }} }" class="space-y-6">
                    @csrf
                    @method('PATCH')

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                        <!-- Phone Number ID -->
                        <div class="sm:col-span-2 space-y-2">
                            <label for="whatsapp_phone_number_id" class="block text-xs font-black uppercase tracking-wider text-slate-600">
                                Meta Phone Number ID <span class="text-rose-500">*</span>
                            </label>
                            <input
                                id="whatsapp_phone_number_id"
                                name="whatsapp_phone_number_id"
                                type="text"
                                value="{{ old('whatsapp_phone_number_id', $phoneNumberId) }}"
                                placeholder="e.g. 105938472910384"
                                class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl text-sm font-semibold text-slate-900 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 outline-none transition-all"
                            />
                            @error('whatsapp_phone_number_id')
                                <p class="text-xs font-semibold text-rose-600">{{ $message }}</p>
                            @enderror
                            <p class="text-[11px] text-slate-400">Found in Meta Developer Portal &rarr; WhatsApp &rarr; API Setup.</p>
                        </div>

                        <!-- Graph API Version -->
                        <div class="space-y-2">
                            <label for="whatsapp_api_version" class="block text-xs font-black uppercase tracking-wider text-slate-600">
                                Graph API Version
                            </label>
                            <input
                                id="whatsapp_api_version"
                                name="whatsapp_api_version"
                                type="text"
                                value="{{ old('whatsapp_api_version', $apiVersion) }}"
                                placeholder="v21.0"
                                required
                                class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl text-sm font-semibold text-slate-900 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 outline-none transition-all"
                            />
                            @error('whatsapp_api_version')
                                <p class="text-xs font-semibold text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Permanent Access Token -->
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <label for="whatsapp_access_token" class="block text-xs font-black uppercase tracking-wider text-slate-600">
                                Permanent System User Access Token <span class="text-rose-500">*</span>
                            </label>
                            @if ($hasAccessToken)
                                <button
                                    type="button"
                                    @click="replaceToken = !replaceToken"
                                    class="text-xs font-bold text-indigo-600 hover:text-indigo-700"
                                    x-text="replaceToken ? 'Keep Existing Token' : 'Replace Saved Token'"
                                ></button>
                            @endif
                        </div>

                        @if ($hasAccessToken)
                            <div x-show="!replaceToken" class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-4 py-3.5 bg-emerald-50/60 border border-emerald-200 rounded-2xl">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <i data-lucide="shield-check" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                                    <span class="text-xs font-mono font-bold text-emerald-900 truncate">{{ $maskedToken }}</span>
                                    <span class="text-[10px] font-black uppercase tracking-wider px-2 py-0.5 rounded-md bg-emerald-100 text-emerald-800 shrink-0">Encrypted</span>
                                </div>
                                <label class="inline-flex items-center gap-2 text-xs font-bold text-rose-600 cursor-pointer shrink-0">
                                    <input type="checkbox" name="clear_access_token" value="1" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                                    Remove Token
                                </label>
                            </div>
                        @endif

                        <div x-show="replaceToken" class="relative">
                            <input
                                id="whatsapp_access_token"
                                name="whatsapp_access_token"
                                :type="showToken ? 'text' : 'password'"
                                placeholder="EAAGm0PX4ZCpsBA..."
                                class="w-full pl-4 pr-20 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl text-sm font-mono text-slate-900 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 outline-none transition-all"
                            />
                            <button
                                type="button"
                                @click="showToken = !showToken"
                                class="absolute right-3 top-1/2 -translate-y-1/2 px-2.5 py-1 text-[11px] font-black uppercase tracking-wider text-slate-500 hover:text-indigo-600 bg-white border border-slate-200 rounded-lg"
                                x-text="showToken ? 'Hide' : 'Show'"
                            ></button>
                        </div>
                        @error('whatsapp_access_token')
                            <p class="text-xs font-semibold text-rose-600">{{ $message }}</p>
                        @enderror
                        <p class="text-[11px] text-slate-400">
                            Generate a permanent System User token in Meta Business Settings with <code class="text-slate-600 font-semibold">whatsapp_business_messaging</code> permission.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 pt-2">
                        <!-- OTP Template Name -->
                        <div class="sm:col-span-2 space-y-2">
                            <label for="whatsapp_otp_template_name" class="block text-xs font-black uppercase tracking-wider text-slate-600">
                                Approved OTP Template Name
                            </label>
                            <input
                                id="whatsapp_otp_template_name"
                                name="whatsapp_otp_template_name"
                                type="text"
                                value="{{ old('whatsapp_otp_template_name', $templateName) }}"
                                placeholder="e.g. auth_otp (leave empty for sandbox text mode)"
                                class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl text-sm font-semibold text-slate-900 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 outline-none transition-all"
                            />
                            @error('whatsapp_otp_template_name')
                                <p class="text-xs font-semibold text-rose-600">{{ $message }}</p>
                            @enderror
                            <p class="text-[11px] text-slate-400">
                                Supports Meta Authentication Templates both with and without a "Copy Code" button automatically.
                            </p>
                        </div>

                        <!-- Template Language -->
                        <div class="space-y-2">
                            <label for="whatsapp_otp_template_lang" class="block text-xs font-black uppercase tracking-wider text-slate-600">
                                Template Language
                            </label>
                            <select
                                id="whatsapp_otp_template_lang"
                                name="whatsapp_otp_template_lang"
                                class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl text-sm font-semibold text-slate-900 focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 outline-none transition-all"
                            >
                                @foreach (['en_US' => 'English (en_US)', 'en' => 'English (en)', 'en_GB' => 'English UK (en_GB)', 'hi' => 'Hindi (hi)'] as $code => $label)
                                    <option value="{{ $code }}" {{ old('whatsapp_otp_template_lang', $templateLang) === $code ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('whatsapp_otp_template_lang')
                                <p class="text-xs font-semibold text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex justify-end">
                        <button
                            type="submit"
                            class="w-full sm:w-auto px-8 py-4 bg-indigo-600 hover:bg-indigo-700 active:scale-[0.99] text-white font-black text-xs uppercase tracking-widest rounded-2xl shadow-lg shadow-indigo-600/20 transition-all flex items-center justify-center gap-2.5"
                        >
                            <i data-lucide="save" class="w-4 h-4"></i>
                            Save WhatsApp Settings
                        </button>
                    </div>
                </form>
            </div>

            <!-- Right Column: Live Test OTP & Meta Setup Guide -->
            <div class="space-y-8">
                <!-- Live Test OTP Card -->
                <div class="bg-white p-6 sm:p-8 rounded-[2.5rem] border border-slate-100 shadow-sm">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-10 h-10 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center">
                            <i data-lucide="send" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-black text-slate-900 tracking-tight">Send Test OTP</h3>
                            <p class="text-[11px] text-slate-400 font-semibold">Verify live delivery on WhatsApp</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('admin.settings.whatsapp.test') }}" class="space-y-4">
                        @csrf
                        <div class="space-y-2">
                            <label for="test_phone" class="block text-xs font-black uppercase tracking-wider text-slate-600">
                                Recipient Mobile (+91)
                            </label>
                            <div class="flex items-stretch bg-slate-50 border border-slate-200 rounded-2xl overflow-hidden focus-within:bg-white focus-within:border-emerald-500 focus-within:ring-4 focus-within:ring-emerald-500/10 transition-all">
                                <span class="px-3.5 flex items-center bg-slate-100 border-r border-slate-200 text-xs font-black text-slate-700 select-none">+91</span>
                                <input
                                    id="test_phone"
                                    name="test_phone"
                                    type="tel"
                                    maxlength="10"
                                    value="{{ old('test_phone', preg_replace('/\D+/', '', (string) (auth()->user()->phone ?? ''))) }}"
                                    placeholder="9876543210"
                                    required
                                    oninput="this.value = this.value.replace(/\D/g, '').slice(0, 10)"
                                    class="w-full px-3.5 py-3 bg-transparent text-sm font-bold text-slate-900 outline-none"
                                />
                            </div>
                            @error('test_phone')
                                <p class="text-xs font-semibold text-rose-600 leading-relaxed">{{ $message }}</p>
                            @enderror
                        </div>

                        <button
                            type="submit"
                            class="w-full py-3.5 px-5 bg-emerald-600 hover:bg-emerald-700 active:scale-[0.99] text-white font-black text-xs uppercase tracking-widest rounded-2xl shadow-lg shadow-emerald-600/20 transition-all flex items-center justify-center gap-2"
                        >
                            <i data-lucide="smartphone" class="w-4 h-4"></i>
                            Send Test WhatsApp OTP
                        </button>
                    </form>
                </div>

                <!-- Quick Meta Cloud API Checklist -->
                <div class="bg-slate-900 text-white p-6 sm:p-8 rounded-[2.5rem] shadow-xl">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-9 h-9 bg-white/10 rounded-xl flex items-center justify-center text-indigo-300">
                            <i data-lucide="help-circle" class="w-5 h-5"></i>
                        </div>
                        <h4 class="text-sm font-black uppercase tracking-wider">Quick Setup Guide</h4>
                    </div>
                    <ol class="space-y-3 text-xs text-slate-300 leading-relaxed list-decimal list-inside">
                        <li>Open <strong class="text-white">developers.facebook.com</strong> &rarr; Your App &rarr; <strong class="text-white">WhatsApp &rarr; API Setup</strong> and copy the <strong class="text-white">Phone Number ID</strong>.</li>
                        <li>In <strong class="text-white">Meta Business Settings &rarr; System Users</strong>, create a permanent token with <code class="text-indigo-300">whatsapp_business_messaging</code>.</li>
                        <li>In <strong class="text-white">WhatsApp Manager &rarr; Message Templates</strong>, create an <strong class="text-white">Authentication</strong> template (e.g. <code class="text-indigo-300">auth_otp</code>) and paste its name &amp; language here.</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
