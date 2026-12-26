<x-app-layout>
    <x-slot name="header">
        SaaS Settings
    </x-slot>

    <style>
        .saas-wrap {
            max-width: 1240px;
            margin: 0 auto;
            padding-bottom: 48px;
        }
        .saas-alert {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 20px;
            border-radius: 18px;
            margin-bottom: 24px;
            font-size: 14px;
            font-weight: 700;
            background: #ECFDF5;
            border: 1px solid #A7F3D0;
            color: #065F46;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.08);
        }
        .saas-hero {
            background: linear-gradient(135deg, #FFFFFF 0%, #F8FAFC 100%);
            border: 1px solid #E2E8F0;
            border-radius: 26px;
            padding: 26px 30px;
            margin-bottom: 28px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            box-shadow: 0 10px 30px -10px rgba(15, 23, 42, 0.05);
            position: relative;
            overflow: hidden;
        }
        .saas-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: {{ $isConfigured ? 'linear-gradient(180deg, #10B981, #059669)' : 'linear-gradient(180deg, #6366F1, #4F46E5)' }};
        }
        .saas-hero-left {
            display: flex;
            align-items: center;
            gap: 18px;
            min-width: 0;
            flex: 1 1 360px;
        }
        .saas-hero-icon {
            width: 56px;
            height: 56px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: linear-gradient(135deg, #DCFCE7 0%, #D1FAE5 100%);
            color: #059669;
            border: 1px solid #A7F3D0;
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.14);
        }
        .saas-hero-title-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }
        .saas-hero-title {
            font-size: 20px;
            font-weight: 800;
            color: #0F172A;
            letter-spacing: -0.02em;
            margin: 0;
        }
        .saas-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }
        .saas-status-active {
            background: #ECFDF5;
            color: #047857;
            border: 1px solid #A7F3D0;
        }
        .saas-status-pending {
            background: #FFFBEB;
            color: #B45309;
            border: 1px solid #FDE68A;
        }
        .saas-hero-desc {
            font-size: 13.5px;
            color: #64748B;
            margin-top: 4px;
            line-height: 1.45;
        }
        .saas-hero-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .saas-meta-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 13px;
            background: #F1F5F9;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 700;
            color: #334155;
        }

        /* Responsive 2-Column Main Grid */
        .saas-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.65fr) minmax(320px, 1fr);
            gap: 28px;
            align-items: start;
        }
        @media (max-width: 1024px) {
            .saas-grid {
                grid-template-columns: 1fr;
            }
        }

        .saas-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 26px;
            padding: 30px;
            box-shadow: 0 12px 32px -12px rgba(15, 23, 42, 0.06);
        }
        @media (max-width: 640px) {
            .saas-card {
                padding: 22px 18px;
                border-radius: 22px;
            }
            .saas-hero {
                padding: 20px 18px;
            }
        }

        .saas-card-head {
            display: flex;
            align-items: center;
            gap: 14px;
            padding-bottom: 20px;
            margin-bottom: 24px;
            border-bottom: 1px solid #F1F5F9;
        }
        .saas-card-icon {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .saas-card-title {
            font-size: 17px;
            font-weight: 800;
            color: #0F172A;
            margin: 0;
            letter-spacing: -0.01em;
        }
        .saas-card-sub {
            font-size: 12.5px;
            color: #64748B;
            font-weight: 500;
            margin-top: 2px;
        }

        .saas-section-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.09em;
            color: #4F46E5;
            background: #EEF2FF;
            padding: 5px 11px;
            border-radius: 8px;
            margin-bottom: 16px;
        }

        .saas-row-2 {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 18px;
        }
        .saas-row-equal {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }
        @media (max-width: 640px) {
            .saas-row-2,
            .saas-row-equal {
                grid-template-columns: 1fr;
            }
        }

        .saas-field {
            margin-bottom: 22px;
        }
        .saas-label-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 8px;
            gap: 8px;
        }
        .saas-label {
            display: block;
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #334155;
            margin: 0;
        }
        .saas-input,
        .saas-select {
            width: 100%;
            padding: 13px 16px !important;
            background-color: #F8FAFC !important;
            border: 1.5px solid #CBD5E1 !important;
            border-radius: 14px !important;
            font-size: 14.5px !important;
            font-weight: 600;
            color: #0F172A !important;
            outline: none !important;
            box-shadow: none !important;
            transition: border-color 0.18s ease, background-color 0.18s ease, box-shadow 0.18s ease;
        }
        .saas-input::placeholder {
            color: #94A3B8;
            font-weight: 500;
        }
        .saas-input:focus,
        .saas-select:focus {
            background-color: #FFFFFF !important;
            border-color: #4F46E5 !important;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.10) !important;
        }
        .saas-hint {
            font-size: 12px;
            color: #64748B;
            margin-top: 6px;
            line-height: 1.4;
        }
        .saas-err {
            font-size: 12px;
            font-weight: 700;
            color: #DC2626;
            margin-top: 6px;
        }

        /* Integrated Password / Token Group */
        .saas-input-group {
            display: flex;
            align-items: stretch;
            background: #F8FAFC;
            border: 1.5px solid #CBD5E1;
            border-radius: 14px;
            overflow: hidden;
            transition: border-color 0.18s ease, background-color 0.18s ease, box-shadow 0.18s ease;
        }
        .saas-input-group:focus-within {
            background: #FFFFFF;
            border-color: #4F46E5;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.10);
        }
        .saas-input-group.emerald-focus:focus-within {
            border-color: #059669;
            box-shadow: 0 0 0 4px rgba(5, 150, 105, 0.12);
        }
        .saas-group-input {
            flex: 1;
            min-width: 0;
            border: none !important;
            background: transparent !important;
            box-shadow: none !important;
            outline: none !important;
            padding: 13px 16px !important;
            font-size: 14.5px !important;
            font-weight: 600;
            color: #0F172A;
        }
        .saas-group-addon-left {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 0 15px;
            background: #F1F5F9;
            border-right: 1.5px solid #CBD5E1;
            font-size: 14px;
            font-weight: 800;
            color: #1E293B;
            user-select: none;
            white-space: nowrap;
        }
        .saas-group-btn-right {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 16px;
            background: transparent;
            border: none;
            border-left: 1px solid #E2E8F0;
            font-size: 11.5px;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #475569;
            cursor: pointer;
            transition: color 0.15s, background-color 0.15s;
        }
        .saas-group-btn-right:hover {
            background: #F1F5F9;
            color: #4F46E5;
        }

        /* Encrypted Token Vault Box */
        .saas-vault-box {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 16px;
            background: #ECFDF5;
            border: 1.5px solid #A7F3D0;
            border-radius: 14px;
        }

        .saas-card-footer {
            margin-top: 28px;
            padding-top: 22px;
            border-top: 1px solid #F1F5F9;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .saas-btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 14px 26px;
            background: linear-gradient(135deg, #4F46E5 0%, #3730A3 100%);
            color: #FFFFFF;
            border: none;
            border-radius: 14px;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            cursor: pointer;
            box-shadow: 0 8px 20px -4px rgba(79, 70, 229, 0.38);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .saas-btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 24px -4px rgba(79, 70, 229, 0.45);
        }
        .saas-btn-emerald {
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 14px 20px;
            background: linear-gradient(135deg, #10B981 0%, #059669 100%);
            color: #FFFFFF;
            border: none;
            border-radius: 14px;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            cursor: pointer;
            box-shadow: 0 8px 20px -4px rgba(16, 185, 129, 0.35);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .saas-btn-emerald:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 24px -4px rgba(16, 185, 129, 0.45);
        }

        /* Dark Setup Guide Card */
        .saas-guide-card {
            background: linear-gradient(145deg, #0F172A 0%, #1E1B4B 100%);
            color: #FFFFFF;
            border-radius: 26px;
            padding: 28px;
            box-shadow: 0 18px 36px -12px rgba(15, 23, 42, 0.35);
            margin-top: 24px;
        }
        .saas-step-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            margin-top: 16px;
        }
        .saas-step-num {
            width: 26px;
            height: 26px;
            border-radius: 9px;
            background: rgba(99, 102, 241, 0.25);
            border: 1px solid rgba(129, 140, 248, 0.4);
            color: #C7D2FE;
            font-size: 12px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 1px;
        }
        .saas-code-chip {
            display: inline-block;
            padding: 1px 7px;
            background: rgba(255, 255, 255, 0.10);
            border-radius: 6px;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 11.5px;
            color: #A5B4FC;
        }
    </style>

    <div class="saas-wrap">
        @if (session('status'))
            <div class="saas-alert">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        @if (session('test_success'))
            <div class="saas-alert">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                <span>{{ session('test_success') }}</span>
            </div>
        @endif

        <!-- Top Hero Status Card -->
        <div class="saas-hero">
            <div class="saas-hero-left">
                <div class="saas-hero-icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
                    </svg>
                </div>
                <div>
                    <div class="saas-hero-title-row">
                        <h2 class="saas-hero-title">Meta WhatsApp Cloud API</h2>
                        @if ($isConfigured)
                            <span class="saas-status-pill saas-status-active">
                                <span style="width:7px;height:7px;border-radius:50%;background:#10B981;display:inline-block;"></span>
                                Active &amp; Connected
                            </span>
                        @else
                            <span class="saas-status-pill saas-status-pending">
                                <span style="width:7px;height:7px;border-radius:50%;background:#F59E0B;display:inline-block;"></span>
                                Setup Needed
                            </span>
                        @endif
                    </div>
                    <p class="saas-hero-desc">
                        Delivers instant 6-digit WhatsApp OTP verification for new organization sign-ups on the Mobile App &amp; Web Portal.
                    </p>
                </div>
            </div>

            <div class="saas-hero-chips">
                <span class="saas-meta-chip">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#4F46E5" stroke-width="2.2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    AES-256 Encrypted
                </span>
                <span class="saas-meta-chip">
                    🇮🇳 India (+91)
                </span>
                <span class="saas-meta-chip">
                    Graph {{ $apiVersion }}
                </span>
            </div>
        </div>

        <!-- Balanced Two-Column SaaS Layout -->
        <div class="saas-grid">
            <!-- Left Main Card: Credentials & Template -->
            <div class="saas-card">
                <div class="saas-card-head">
                    <div class="saas-card-icon" style="background:#EEF2FF; color:#4F46E5; border:1px solid #E0E7FF;">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="saas-card-title">API Credentials &amp; OTP Template</h3>
                        <p class="saas-card-sub">Configure your Meta Business Graph API sender and authentication template</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.settings.whatsapp.update') }}" x-data="{ showToken: false, replaceToken: {{ $hasAccessToken ? 'false' : 'true' }} }">
                    @csrf
                    @method('PATCH')

                    <div class="saas-section-tag">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                        1. Graph API Endpoint
                    </div>

                    <div class="saas-row-equal">
                        <div class="saas-field">
                            <div class="saas-label-row">
                                <label for="whatsapp_phone_number_id" class="saas-label">
                                    WhatsApp Phone Number ID <span style="color:#EF4444;">*</span>
                                </label>
                            </div>
                            <input
                                id="whatsapp_phone_number_id"
                                name="whatsapp_phone_number_id"
                                type="text"
                                value="{{ old('whatsapp_phone_number_id', $phoneNumberId) }}"
                                placeholder="e.g. 1235536072981098"
                                class="saas-input"
                            />
                            @error('whatsapp_phone_number_id')
                                <p class="saas-err">{{ $message }}</p>
                            @enderror
                            <p class="saas-hint">Meta Developer Portal &rarr; WhatsApp &rarr; API Setup.</p>
                        </div>

                        <div class="saas-field">
                            <div class="saas-label-row">
                                <label for="whatsapp_waba_id" class="saas-label">
                                    WhatsApp Business Account ID (WABA ID)
                                </label>
                            </div>
                            <input
                                id="whatsapp_waba_id"
                                name="whatsapp_waba_id"
                                type="text"
                                value="{{ old('whatsapp_waba_id', $wabaId ?? '') }}"
                                placeholder="e.g. 2934433673575027"
                                class="saas-input"
                            />
                            @error('whatsapp_waba_id')
                                <p class="saas-err">{{ $message }}</p>
                            @enderror
                            <p class="saas-hint">Your Meta WABA identifier for template management.</p>
                        </div>
                    </div>

                    <div class="saas-field">
                        <div class="saas-label-row">
                            <label for="whatsapp_api_version" class="saas-label">Graph API Version</label>
                        </div>
                        <select id="whatsapp_api_version" name="whatsapp_api_version" class="saas-select">
                            @foreach (['v22.0', 'v21.0', 'v20.0', 'v19.0'] as $ver)
                                <option value="{{ $ver }}" {{ old('whatsapp_api_version', $apiVersion) === $ver ? 'selected' : '' }}>
                                    {{ $ver }}
                                </option>
                            @endforeach
                            @if (!in_array(old('whatsapp_api_version', $apiVersion), ['v22.0', 'v21.0', 'v20.0', 'v19.0']))
                                <option value="{{ old('whatsapp_api_version', $apiVersion) }}" selected>
                                    {{ old('whatsapp_api_version', $apiVersion) }}
                                </option>
                            @endif
                        </select>
                        @error('whatsapp_api_version')
                            <p class="saas-err">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Permanent Access Token -->
                    <div class="saas-field">
                        <div class="saas-label-row">
                            <label for="whatsapp_access_token" class="saas-label">
                                Permanent System User Access Token <span style="color:#EF4444;">*</span>
                            </label>
                            @if ($hasAccessToken)
                                <button
                                    type="button"
                                    @click="replaceToken = !replaceToken"
                                    style="background:none;border:none;color:#4F46E5;font-size:12px;font-weight:800;cursor:pointer;"
                                    x-text="replaceToken ? 'Cancel Replacement' : 'Replace Saved Token'"
                                ></button>
                            @endif
                        </div>

                        @if ($hasAccessToken)
                            <div x-show="!replaceToken" class="saas-vault-box">
                                <div style="display:flex;align-items:center;gap:10px;min-width:0;">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2.2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                                    <span style="font-family:monospace;font-size:13px;font-weight:700;color:#065F46;overflow:hidden;text-overflow:ellipsis;">{{ $maskedToken }}</span>
                                    <span style="font-size:10px;font-weight:800;text-transform:uppercase;padding:3px 8px;border-radius:6px;background:#D1FAE5;color:#065F46;">Stored Encrypted</span>
                                </div>
                                <label style="display:inline-flex;align-items:center;gap:6px;font-size:12px;font-weight:700;color:#DC2626;cursor:pointer;">
                                    <input type="checkbox" name="clear_access_token" value="1" style="border-radius:4px;">
                                    Remove Token
                                </label>
                            </div>
                        @endif

                        <div x-show="replaceToken" class="saas-input-group">
                            <input
                                id="whatsapp_access_token"
                                name="whatsapp_access_token"
                                :type="showToken ? 'text' : 'password'"
                                placeholder="EAAGm0PX4ZCpsBA..."
                                class="saas-group-input"
                                style="font-family: ui-monospace, SFMono-Regular, Menlo, monospace;"
                            />
                            <button
                                type="button"
                                @click="showToken = !showToken"
                                class="saas-group-btn-right"
                                x-text="showToken ? 'HIDE' : 'SHOW'"
                            ></button>
                        </div>
                        @error('whatsapp_access_token')
                            <p class="saas-err">{{ $message }}</p>
                        @enderror
                        <p class="saas-hint">
                            Generate a permanent System User token in Meta Business Settings with <strong>whatsapp_business_messaging</strong> permission.
                        </p>
                    </div>

                    <div style="height:1px;background:#F1F5F9;margin:26px 0 22px;"></div>

                    <div class="saas-section-tag">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                        2. OTP Message Template
                    </div>

                    <div class="saas-row-2">
                        <div class="saas-field" style="margin-bottom:0;">
                            <div class="saas-label-row">
                                <label for="whatsapp_otp_template_name" class="saas-label">Approved OTP Template Name</label>
                            </div>
                            <input
                                id="whatsapp_otp_template_name"
                                name="whatsapp_otp_template_name"
                                type="text"
                                value="{{ old('whatsapp_otp_template_name', $templateName) }}"
                                placeholder="e.g. auth_otp (blank = sandbox text)"
                                class="saas-input"
                            />
                            @error('whatsapp_otp_template_name')
                                <p class="saas-err">{{ $message }}</p>
                            @enderror
                            <p class="saas-hint">Works automatically with or without a Meta "Copy Code" button.</p>
                        </div>

                        <div class="saas-field" style="margin-bottom:0;">
                            <div class="saas-label-row">
                                <label for="whatsapp_otp_template_lang" class="saas-label">Template Language</label>
                            </div>
                            <select id="whatsapp_otp_template_lang" name="whatsapp_otp_template_lang" class="saas-select">
                                @foreach (['en' => 'English (en)', 'en_US' => 'English US (en_US)', 'en_GB' => 'English UK (en_GB)', 'hi' => 'Hindi (hi)'] as $code => $label)
                                    <option value="{{ $code }}" {{ old('whatsapp_otp_template_lang', $templateLang) === $code ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('whatsapp_otp_template_lang')
                                <p class="saas-err">{{ $message }}</p>
                            @enderror
                            <p class="saas-hint">Must match template locale in Meta.</p>
                        </div>
                    </div>

                    <div class="saas-card-footer">
                        <div style="display:flex;align-items:center;gap:8px;font-size:12px;color:#64748B;font-weight:600;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                            Changes apply immediately across App &amp; Web
                        </div>

                        <button type="submit" class="saas-btn-primary">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                            Save WhatsApp Settings
                        </button>
                    </div>
                </form>
            </div>

            <!-- Right Column: Live Test Console & Quick Setup Guide -->
            <div>
                <!-- Live Test Console -->
                <div class="saas-card">
                    <div class="saas-card-head" style="margin-bottom:20px;padding-bottom:16px;">
                        <div class="saas-card-icon" style="background:#ECFDF5; color:#059669; border:1px solid #A7F3D0;">
                            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="saas-card-title">Test OTP Delivery</h3>
                            <p class="saas-card-sub">Send a live 6-digit test code via WhatsApp</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('admin.settings.whatsapp.test') }}">
                        @csrf
                        <div class="saas-field" style="margin-bottom:18px;">
                            <div class="saas-label-row">
                                <label for="test_phone" class="saas-label">Recipient Mobile Number</label>
                            </div>
                            <div class="saas-input-group emerald-focus">
                                <span class="saas-group-addon-left">🇮🇳 +91</span>
                                <input
                                    id="test_phone"
                                    name="test_phone"
                                    type="tel"
                                    maxlength="10"
                                    value="{{ old('test_phone', substr(preg_replace('/\D+/', '', (string) (auth()->user()->phone ?? '')), -10)) }}"
                                    placeholder="98765 43210"
                                    required
                                    oninput="this.value = this.value.replace(/\D/g, '').slice(0, 10)"
                                    class="saas-group-input"
                                    style="letter-spacing:0.04em;font-weight:700;"
                                />
                            </div>
                            @error('test_phone')
                                <p class="saas-err">{{ $message }}</p>
                            @enderror
                            <p class="saas-hint">Save your credentials first, then test instant delivery here.</p>
                        </div>

                        <button type="submit" class="saas-btn-emerald">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                            Send Test WhatsApp OTP
                        </button>
                    </form>
                </div>

                <!-- Step-by-Step Meta Setup Guide -->
                <div class="saas-guide-card">
                    <div style="display:flex;align-items:center;gap:12px;padding-bottom:16px;border-bottom:1px solid rgba(255,255,255,0.10);">
                        <div style="width:38px;height:38px;border-radius:11px;background:rgba(255,255,255,0.10);display:flex;align-items:center;justify-content:center;color:#A5B4FC;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                        </div>
                        <div>
                            <h4 style="margin:0;font-size:14.5px;font-weight:800;letter-spacing:0.02em;">Meta Cloud Quick Setup</h4>
                            <p style="margin:2px 0 0;font-size:11.5px;color:#94A3B8;">3 steps in Meta Business Suite</p>
                        </div>
                    </div>

                    <div class="saas-step-item">
                        <span class="saas-step-num">1</span>
                        <div style="font-size:12.5px;color:#CBD5E1;line-height:1.55;">
                            Go to <strong style="color:#fff;">developers.facebook.com</strong> &rarr; Your App &rarr; <strong style="color:#fff;">WhatsApp &rarr; API Setup</strong> and copy your <strong style="color:#fff;">Phone Number ID</strong>.
                        </div>
                    </div>

                    <div class="saas-step-item">
                        <span class="saas-step-num">2</span>
                        <div style="font-size:12.5px;color:#CBD5E1;line-height:1.55;">
                            In <strong style="color:#fff;">Business Settings &rarr; System Users</strong>, generate a permanent token with <span class="saas-code-chip">whatsapp_business_messaging</span>.
                        </div>
                    </div>

                    <div class="saas-step-item">
                        <span class="saas-step-num">3</span>
                        <div style="font-size:12.5px;color:#CBD5E1;line-height:1.55;">
                            In <strong style="color:#fff;">WhatsApp Manager &rarr; Message Templates</strong>, create an <strong style="color:#fff;">Authentication</strong> template (e.g. <span class="saas-code-chip">auth_otp</span>) and enter its name &amp; language.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
