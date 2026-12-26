@php
    $isForgotEntry = ($initialMode ?? 'auth') === 'forgot';
@endphp

@if (session('status'))
    <div class="session-status">{{ session('status') }}</div>
@endif

<style>
    .wa-phone-box {
        display: flex;
        align-items: stretch;
        border: 1.5px solid var(--border);
        border-radius: 14px;
        background: var(--surface);
        overflow: hidden;
        transition: all 0.2s ease;
    }
    .wa-phone-box:focus-within {
        border-color: var(--primary);
        background: #fff;
        box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.08);
    }
    .wa-prefix {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 0 14px;
        background: #F1F5F9;
        border-right: 1.5px solid var(--border);
        font-weight: 700;
        font-size: 15px;
        color: var(--text-primary);
        user-select: none;
        white-space: nowrap;
    }
    .wa-phone-input {
        flex: 1;
        border: none !important;
        background: transparent !important;
        box-shadow: none !important;
        padding: 14px 16px;
        font-size: 16px;
        font-weight: 600;
        letter-spacing: 0.5px;
        color: var(--text-primary);
        outline: none;
        width: 100%;
    }
    .wa-chip {
        display: inline-flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        padding: 10px 14px;
        background: #F8FAFC;
        border: 1px solid var(--border);
        border-radius: 12px;
        margin-bottom: 20px;
        font-size: 14px;
        font-weight: 600;
        color: var(--text-primary);
    }
    .wa-chip-verified {
        background: #ECFDF5;
        border-color: #A7F3D0;
        color: #065F46;
    }
    .wa-change-btn {
        background: none;
        border: none;
        color: var(--primary);
        font-weight: 700;
        font-size: 13px;
        cursor: pointer;
        padding: 2px 6px;
    }
    .wa-change-btn:disabled {
        opacity: 0.55;
        cursor: wait;
    }
    .wa-banner {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 12px 14px;
        background: #ECFDF5;
        border: 1px solid #A7F3D0;
        border-radius: 14px;
        margin-bottom: 20px;
        color: #065F46;
        font-size: 13px;
        line-height: 1.45;
    }
    .wa-otp-input {
        text-align: center;
        font-size: 24px !important;
        font-weight: 800 !important;
        letter-spacing: 10px;
        padding: 14px 12px !important;
    }
    .wa-error-box {
        background: #FEF2F2;
        border: 1px solid #FECACA;
        color: #B91C1C;
        padding: 11px 14px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 500;
        margin-bottom: 18px;
        display: none;
    }
    .wa-pw-wrap {
        position: relative;
    }
    .wa-pw-toggle {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: var(--text-secondary);
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        padding: 4px 6px;
    }
    .btn-whatsapp {
        width: 100%;
        padding: 16px;
        background: linear-gradient(135deg, #16A34A 0%, #15803D 100%);
        color: #fff;
        border: none;
        border-radius: 14px;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 4px 14px rgba(22, 163, 74, 0.3);
        transition: all 0.2s ease;
    }
    .btn-primary:disabled, .btn-whatsapp:disabled {
        opacity: 0.65;
        cursor: not-allowed;
    }
    .wa-step-dots {
        display: flex;
        gap: 6px;
        margin-bottom: 16px;
    }
    .wa-dot {
        height: 5px;
        border-radius: 4px;
        background: #E2E8F0;
        flex: 1;
        transition: background 0.25s ease;
    }
    .wa-dot.active {
        background: var(--primary);
    }
    .wa-dot.done {
        background: #10B981;
    }
</style>

<div id="unified-auth-app">
    <div id="wa-step-indicator" class="wa-step-dots" style="{{ $isForgotEntry ? 'display: flex;' : 'display: none;' }}">
        <div id="dot-1" class="wa-dot active"></div>
        <div id="dot-2" class="wa-dot"></div>
        <div id="dot-3" class="wa-dot"></div>
    </div>

    <h2 id="wa-title" class="auth-card-title">
        {{ $isForgotEntry ? 'Reset Your Password' : 'Sign In or Register' }}
    </h2>
    <p id="wa-subtitle" class="auth-card-desc">
        {{ $isForgotEntry ? 'Enter your registered 10-digit WhatsApp mobile number to receive a reset OTP' : 'Enter your 10-digit WhatsApp mobile number to continue' }}
    </p>

    <div id="wa-error" class="wa-error-box"></div>

    <!-- STEP 1: MOBILE NUMBER -->
    <form id="step-mobile-form" onsubmit="return handleCheckMobile(event)">
        <div class="form-group">
            <label for="wa-phone">Mobile Number</label>
            <div class="wa-phone-box">
                <div class="wa-prefix">🇮🇳 +91</div>
                <input
                    id="wa-phone"
                    type="tel"
                    inputmode="numeric"
                    maxlength="10"
                    pattern="[6-9][0-9]{9}"
                    class="wa-phone-input"
                    placeholder="98765 43210"
                    required
                    autofocus
                    autocomplete="tel-national"
                    oninput="this.value = this.value.replace(/\D/g, '').slice(0, 10)"
                />
            </div>
        </div>

        <button type="submit" id="btn-check-mobile" class="btn-primary">
            {{ $isForgotEntry ? 'Send WhatsApp OTP' : 'Continue' }}
        </button>

        @if ($isForgotEntry)
            <div class="auth-footer">
                Remember your password? <a href="{{ route('login') }}">Sign In</a>
            </div>
        @endif
    </form>

    <!-- STEP 2A: EXISTING USER PASSWORD LOGIN -->
    <form id="step-password-form" style="display: none;" onsubmit="return handleMobileLogin(event)">
        <div class="wa-chip">
            <span id="login-phone-display">+91</span>
            <button type="button" class="wa-change-btn" onclick="resetToMobileStep()">Change</button>
        </div>

        <div class="form-group">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                <label for="wa-login-password" style="margin-bottom: 0;">Password</label>
                <button
                    type="button"
                    id="btn-forgot-pw"
                    class="wa-change-btn"
                    style="font-size: 13px; padding: 0;"
                    onclick="handleStartForgotPassword()"
                >
                    Forgot Password?
                </button>
            </div>
            <div class="wa-pw-wrap">
                <input
                    id="wa-login-password"
                    type="password"
                    placeholder="Enter your password"
                    required
                    autocomplete="current-password"
                    style="padding-right: 64px;"
                />
                <button type="button" class="wa-pw-toggle" onclick="togglePw('wa-login-password', this)">SHOW</button>
            </div>
        </div>

        <div class="form-check">
            <input id="wa-remember" type="checkbox" checked>
            <label for="wa-remember">Keep me signed in</label>
        </div>

        <button type="submit" id="btn-login-submit" class="btn-primary">Sign In</button>
    </form>

    <!-- STEP 2B: WHATSAPP OTP VERIFICATION (NEW ACCOUNT OR PASSWORD RESET) -->
    <form id="step-otp-form" style="display: none;" onsubmit="return handleVerifyOtp(event)">
        <div class="wa-chip">
            <span id="otp-phone-display">+91</span>
            <button type="button" class="wa-change-btn" onclick="resetToMobileStep()">Change</button>
        </div>

        <div class="wa-banner">
            <span style="font-size: 18px; line-height: 1;">💬</span>
            <div>
                <strong>Check your WhatsApp!</strong><br>
                <span id="otp-banner-desc">We sent a 6-digit verification code to your WhatsApp number.</span>
                <div id="dev-otp-hint" style="display:none; margin-top:4px; font-weight:700;"></div>
            </div>
        </div>

        <div class="form-group">
            <label for="wa-otp-code">6-Digit WhatsApp OTP</label>
            <input
                id="wa-otp-code"
                type="text"
                inputmode="numeric"
                maxlength="6"
                class="form-input wa-otp-input"
                placeholder="••••••"
                required
                autocomplete="one-time-code"
                oninput="this.value = this.value.replace(/\D/g, '').slice(0, 6)"
            />
        </div>

        <button type="submit" id="btn-verify-otp" class="btn-whatsapp">Verify WhatsApp OTP</button>

        <div class="auth-footer" style="margin-top: 18px;">
            <span id="resend-timer-text">Resend code in <strong id="resend-seconds">30</strong>s</span>
            <button
                type="button"
                id="btn-resend-otp"
                class="wa-change-btn"
                style="display: none; font-size: 14px;"
                onclick="handleResendOtp()"
            >
                Resend OTP on WhatsApp
            </button>
        </div>
    </form>

    <!-- STEP 3A: COMPLETE NEW REGISTRATION PROFILE & AUTO-LOGIN -->
    <form id="step-profile-form" style="display: none;" onsubmit="return handleCompleteRegistration(event)">
        <div class="wa-chip wa-chip-verified">
            <span id="verified-phone-display">+91 • Verified ✓</span>
            <span style="font-size: 12px; font-weight: 700;">WhatsApp Verified</span>
        </div>

        <div class="form-group">
            <label for="wa-reg-name">Full Name / Company Name</label>
            <input
                id="wa-reg-name"
                type="text"
                placeholder="e.g. Sandeep Rathod"
                required
                autocomplete="name"
            />
        </div>

        <div class="form-group">
            <label for="wa-reg-email">Email Address</label>
            <input
                id="wa-reg-email"
                type="email"
                placeholder="you@company.com"
                required
                autocomplete="email"
            />
        </div>

        <div class="form-group">
            <label for="wa-reg-password">Create Password</label>
            <div class="wa-pw-wrap">
                <input
                    id="wa-reg-password"
                    type="password"
                    placeholder="Minimum 8 characters"
                    minlength="8"
                    required
                    autocomplete="new-password"
                    style="padding-right: 64px;"
                />
                <button type="button" class="wa-pw-toggle" onclick="togglePw('wa-reg-password', this)">SHOW</button>
            </div>
        </div>

        <button type="submit" id="btn-register-submit" class="btn-primary">Complete &amp; Sign In</button>
    </form>

    <!-- STEP 3B: SET NEW PASSWORD AFTER WHATSAPP OTP RESET -->
    <form id="step-reset-password-form" style="display: none;" onsubmit="return handleResetPasswordSubmit(event)">
        <div class="wa-chip wa-chip-verified">
            <span id="reset-verified-phone-display">+91 • Verified ✓</span>
            <span style="font-size: 12px; font-weight: 700;">WhatsApp Verified</span>
        </div>

        <div class="form-group">
            <label for="wa-new-password">New Password</label>
            <div class="wa-pw-wrap">
                <input
                    id="wa-new-password"
                    type="password"
                    placeholder="Minimum 8 characters"
                    minlength="8"
                    required
                    autocomplete="new-password"
                    style="padding-right: 64px;"
                />
                <button type="button" class="wa-pw-toggle" onclick="togglePw('wa-new-password', this)">SHOW</button>
            </div>
        </div>

        <button type="submit" id="btn-reset-pw-submit" class="btn-primary">Update Password &amp; Sign In</button>
    </form>
</div>

<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const isDirectForgotPage = {{ $isForgotEntry ? 'true' : 'false' }};
    let otpFlowMode = isDirectForgotPage ? 'reset' : 'register';
    let activePhone = '';
    let verificationToken = '';
    let resendInterval = null;

    function formatDisplayPhone(tenDigits) {
        return '+91 ' + tenDigits.slice(0, 5) + ' ' + tenDigits.slice(5);
    }

    function showError(msg) {
        const box = document.getElementById('wa-error');
        if (!msg) {
            box.style.display = 'none';
            box.textContent = '';
            return;
        }
        box.textContent = msg;
        box.style.display = 'block';
    }

    function extractErrorMessage(data, fallback) {
        if (data && data.errors) {
            const firstKey = Object.keys(data.errors)[0];
            if (firstKey && data.errors[firstKey][0]) {
                return data.errors[firstKey][0];
            }
        }
        return (data && data.message) ? data.message : fallback;
    }

    function togglePw(inputId, btn) {
        const el = document.getElementById(inputId);
        if (el.type === 'password') {
            el.type = 'text';
            btn.textContent = 'HIDE';
        } else {
            el.type = 'password';
            btn.textContent = 'SHOW';
        }
    }

    function updateStepHeader(step, firstName = '') {
        const title = document.getElementById('wa-title');
        const subtitle = document.getElementById('wa-subtitle');
        const dots = document.getElementById('wa-step-indicator');
        const d1 = document.getElementById('dot-1');
        const d2 = document.getElementById('dot-2');
        const d3 = document.getElementById('dot-3');

        document.getElementById('step-mobile-form').style.display = step === 'mobile' ? 'block' : 'none';
        document.getElementById('step-password-form').style.display = step === 'password' ? 'block' : 'none';
        document.getElementById('step-otp-form').style.display = step === 'otp' ? 'block' : 'none';
        document.getElementById('step-profile-form').style.display = step === 'profile' ? 'block' : 'none';
        document.getElementById('step-reset-password-form').style.display = step === 'reset-password' ? 'block' : 'none';
        showError('');

        if (step === 'mobile') {
            otpFlowMode = isDirectForgotPage ? 'reset' : 'register';
            if (isDirectForgotPage) {
                dots.style.display = 'flex';
                d1.className = 'wa-dot active';
                d2.className = 'wa-dot';
                d3.className = 'wa-dot';
                title.textContent = 'Reset Your Password';
                subtitle.textContent = 'Enter your registered 10-digit WhatsApp mobile number to receive a reset OTP';
            } else {
                dots.style.display = 'none';
                title.textContent = 'Sign In or Register';
                subtitle.textContent = 'Enter your 10-digit WhatsApp mobile number to continue';
            }
            setTimeout(() => document.getElementById('wa-phone').focus(), 50);
        } else if (step === 'password') {
            dots.style.display = 'none';
            title.textContent = firstName ? ('Welcome back, ' + firstName + '!') : 'Welcome back!';
            subtitle.textContent = 'Enter your password to sign in to your account';
            document.getElementById('login-phone-display').textContent = formatDisplayPhone(activePhone);
            setTimeout(() => document.getElementById('wa-login-password').focus(), 50);
        } else if (step === 'otp') {
            dots.style.display = 'flex';
            d1.className = 'wa-dot done';
            d2.className = 'wa-dot active';
            d3.className = 'wa-dot';
            if (otpFlowMode === 'reset') {
                title.textContent = 'Reset Password via WhatsApp';
                subtitle.textContent = 'Verify the 6-digit OTP sent to your WhatsApp to set a new password';
                document.getElementById('otp-banner-desc').textContent = 'We sent a 6-digit password reset code to your WhatsApp.';
            } else {
                title.textContent = 'Verify WhatsApp OTP';
                subtitle.textContent = 'New number detected — verify once to create your account';
                document.getElementById('otp-banner-desc').textContent = 'We sent a 6-digit verification code to your WhatsApp number.';
            }
            document.getElementById('otp-phone-display').textContent = formatDisplayPhone(activePhone);
            setTimeout(() => document.getElementById('wa-otp-code').focus(), 50);
        } else if (step === 'profile') {
            dots.style.display = 'flex';
            d1.className = 'wa-dot done';
            d2.className = 'wa-dot done';
            d3.className = 'wa-dot active';
            title.textContent = 'Complete Your Account';
            subtitle.textContent = 'Just a few details to finish setting up your workspace';
            document.getElementById('verified-phone-display').textContent = formatDisplayPhone(activePhone);
            setTimeout(() => document.getElementById('wa-reg-name').focus(), 50);
        } else if (step === 'reset-password') {
            dots.style.display = 'flex';
            d1.className = 'wa-dot done';
            d2.className = 'wa-dot done';
            d3.className = 'wa-dot active';
            title.textContent = 'Set New Password';
            subtitle.textContent = 'Choose a strong password to secure your account and sign in';
            document.getElementById('reset-verified-phone-display').textContent = formatDisplayPhone(activePhone);
            setTimeout(() => document.getElementById('wa-new-password').focus(), 50);
        }
    }

    function resetToMobileStep() {
        if (resendInterval) clearInterval(resendInterval);
        verificationToken = '';
        document.getElementById('wa-login-password').value = '';
        document.getElementById('wa-otp-code').value = '';
        document.getElementById('wa-new-password').value = '';
        updateStepHeader('mobile');
    }

    function startResendCountdown(seconds) {
        if (resendInterval) clearInterval(resendInterval);
        let remaining = seconds || 30;
        const timerText = document.getElementById('resend-timer-text');
        const secSpan = document.getElementById('resend-seconds');
        const resendBtn = document.getElementById('btn-resend-otp');

        timerText.style.display = 'inline';
        resendBtn.style.display = 'none';
        secSpan.textContent = remaining;

        resendInterval = setInterval(() => {
            remaining--;
            if (remaining <= 0) {
                clearInterval(resendInterval);
                timerText.style.display = 'none';
                resendBtn.style.display = 'inline-block';
            } else {
                secSpan.textContent = remaining;
            }
        }, 1000);
    }

    function updateDevOtpBanner(data) {
        const hint = document.getElementById('dev-otp-hint');
        if (data && data.dev_otp) {
            hint.textContent = 'Dev Mode OTP: ' + data.dev_otp;
            hint.style.display = 'block';
        } else {
            hint.style.display = 'none';
        }
    }

    async function postJson(url, payload) {
        const res = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify(payload),
        });
        const data = await res.json().catch(() => ({}));
        if (!res.ok) {
            throw new Error(extractErrorMessage(data, 'Something went wrong. Please try again.'));
        }
        return data;
    }

    async function handleCheckMobile(e) {
        e.preventDefault();
        showError('');
        const phoneInput = document.getElementById('wa-phone').value.trim();
        if (!/^[6-9]\d{9}$/.test(phoneInput)) {
            showError('Please enter a valid 10-digit Indian mobile number.');
            return false;
        }

        const btn = document.getElementById('btn-check-mobile');
        const defaultLabel = isDirectForgotPage ? 'Send WhatsApp OTP' : 'Continue';
        btn.disabled = true;
        btn.textContent = isDirectForgotPage ? 'Sending OTP...' : 'Checking...';

        try {
            if (isDirectForgotPage) {
                otpFlowMode = 'reset';
                const data = await postJson('{{ route('auth.mobile.forgot.send-otp') }}', {
                    phone: phoneInput,
                    resend: false,
                });
                activePhone = data.phone;
                updateDevOtpBanner(data);
                updateStepHeader('otp');
                startResendCountdown(data.resend_in || 30);
            } else {
                const data = await postJson('{{ route('auth.mobile.check') }}', { phone: phoneInput });
                activePhone = data.phone;

                if (data.exists) {
                    updateStepHeader('password', data.first_name || '');
                } else {
                    otpFlowMode = 'register';
                    updateDevOtpBanner(data);
                    updateStepHeader('otp');
                    startResendCountdown(data.resend_in || 30);
                }
            }
        } catch (err) {
            showError(err.message);
        } finally {
            btn.disabled = false;
            btn.textContent = defaultLabel;
        }
        return false;
    }

    async function handleStartForgotPassword() {
        if (!activePhone) return;
        showError('');
        const forgotBtn = document.getElementById('btn-forgot-pw');
        forgotBtn.disabled = true;
        forgotBtn.textContent = 'Sending OTP...';

        try {
            otpFlowMode = 'reset';
            const data = await postJson('{{ route('auth.mobile.forgot.send-otp') }}', {
                phone: activePhone,
                resend: false,
            });
            document.getElementById('wa-otp-code').value = '';
            updateDevOtpBanner(data);
            updateStepHeader('otp');
            startResendCountdown(data.resend_in || 30);
        } catch (err) {
            showError(err.message);
        } finally {
            forgotBtn.disabled = false;
            forgotBtn.textContent = 'Forgot Password?';
        }
    }

    async function handleMobileLogin(e) {
        e.preventDefault();
        showError('');
        const password = document.getElementById('wa-login-password').value;
        const remember = document.getElementById('wa-remember').checked;

        const btn = document.getElementById('btn-login-submit');
        btn.disabled = true;
        btn.textContent = 'Signing in...';

        try {
            const data = await postJson('{{ route('auth.mobile.login') }}', {
                phone: activePhone,
                password: password,
                remember: remember,
            });
            window.location.href = data.redirect || '/dashboard';
        } catch (err) {
            showError(err.message);
            btn.disabled = false;
            btn.textContent = 'Sign In';
        }
        return false;
    }

    async function handleResendOtp() {
        showError('');
        const resendBtn = document.getElementById('btn-resend-otp');
        resendBtn.disabled = true;
        resendBtn.textContent = 'Sending...';

        try {
            const endpoint = otpFlowMode === 'reset'
                ? '{{ route('auth.mobile.forgot.send-otp') }}'
                : '{{ route('auth.mobile.send-otp') }}';
            const payload = otpFlowMode === 'reset'
                ? { phone: activePhone, resend: true }
                : { phone: activePhone };

            const data = await postJson(endpoint, payload);
            updateDevOtpBanner(data);
            startResendCountdown(data.resend_in || 30);
        } catch (err) {
            showError(err.message);
        } finally {
            resendBtn.disabled = false;
            resendBtn.textContent = 'Resend OTP on WhatsApp';
        }
    }

    async function handleVerifyOtp(e) {
        e.preventDefault();
        showError('');
        const otp = document.getElementById('wa-otp-code').value.trim();
        if (otp.length !== 6) {
            showError('Please enter the 6-digit OTP sent to your WhatsApp.');
            return false;
        }

        const btn = document.getElementById('btn-verify-otp');
        btn.disabled = true;
        btn.textContent = 'Verifying...';

        try {
            const data = await postJson('{{ route('auth.mobile.verify-otp') }}', {
                phone: activePhone,
                otp: otp,
            });
            verificationToken = data.verification_token;
            if (resendInterval) clearInterval(resendInterval);
            updateStepHeader(otpFlowMode === 'reset' ? 'reset-password' : 'profile');
        } catch (err) {
            showError(err.message);
        } finally {
            btn.disabled = false;
            btn.textContent = 'Verify WhatsApp OTP';
        }
        return false;
    }

    async function handleCompleteRegistration(e) {
        e.preventDefault();
        showError('');
        const name = document.getElementById('wa-reg-name').value.trim();
        const email = document.getElementById('wa-reg-email').value.trim();
        const password = document.getElementById('wa-reg-password').value;

        const btn = document.getElementById('btn-register-submit');
        btn.disabled = true;
        btn.textContent = 'Creating Account...';

        try {
            const data = await postJson('{{ route('auth.mobile.register') }}', {
                phone: activePhone,
                verification_token: verificationToken,
                name: name,
                email: email,
                password: password,
            });
            window.location.href = data.redirect || '/dashboard';
        } catch (err) {
            showError(err.message);
            btn.disabled = false;
            btn.textContent = 'Complete & Sign In';
        }
        return false;
    }

    async function handleResetPasswordSubmit(e) {
        e.preventDefault();
        showError('');
        const password = document.getElementById('wa-new-password').value;

        const btn = document.getElementById('btn-reset-pw-submit');
        btn.disabled = true;
        btn.textContent = 'Updating Password...';

        try {
            const data = await postJson('{{ route('auth.mobile.forgot.reset') }}', {
                phone: activePhone,
                verification_token: verificationToken,
                password: password,
            });
            window.location.href = data.redirect || '/dashboard';
        } catch (err) {
            showError(err.message);
            btn.disabled = false;
            btn.textContent = 'Update Password & Sign In';
        }
        return false;
    }
</script>
