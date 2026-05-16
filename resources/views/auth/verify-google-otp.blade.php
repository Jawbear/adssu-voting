<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Email - ADSSU Online Voting System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: { fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] }, colors: { brand: { 50: '#ECFDF5', 100: '#D1FAE5', 200: '#A7F3D0', 400: '#34D399', 500: '#10B981', 600: '#059669', 700: '#047857', 800: '#065F46', 900: '#064E3B' }, gold: { 400: '#FBBF24', 500: '#F59E0B', 600: '#D97706' } } } }
        }
    </script>
    <style>
        * { font-family: 'Inter', system-ui, sans-serif; }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .fade-up { animation: fadeUp 0.6s ease-out both; }
        .otp-input:focus { border-color: #059669; box-shadow: 0 0 0 4px rgba(5, 150, 105, 0.1); }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-3 relative overflow-hidden antialiased">
    {{-- Background --}}
    <div class="fixed inset-0 z-0">
        <img src="/images/background.webp" alt="" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-brand-900/60 backdrop-blur-[2px]"></div>
    </div>

    <div class="relative z-10 w-full max-w-sm fade-up">
        <div class="bg-white/95 backdrop-blur-xl rounded-2xl shadow-2xl overflow-hidden border border-white/50">
            {{-- Header --}}
            <div class="bg-gradient-to-br from-brand-700 via-brand-600 to-brand-800 px-6 py-5 text-center relative overflow-hidden">
                <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMjAiIGN5PSIyMCIgcj0iMSIgZmlsbD0icmdiYSgyNTUsMjU1LDI1NSwwLjA1KSIvPjwvc3ZnPg==')]"></div>
                <div class="relative">
                    <img src="/images/logo.jpg" alt="ADSSU Logo" class="w-16 h-16 rounded-full border-3 border-gold-400/50 shadow-xl mx-auto mb-2 object-cover bg-white">
                    <h2 class="text-gold-400 font-extrabold text-base tracking-[0.12em] uppercase">ADSSU</h2>
                    <h1 class="text-white font-bold text-sm mt-0.5">Email Verification</h1>
                </div>
            </div>

            {{-- Body --}}
            <div class="px-5 py-5">
                @if($errors->any())
                    <div class="bg-red-50 text-red-700 rounded-xl px-3 py-2.5 mb-4 text-xs font-semibold flex items-center gap-2 border border-red-100">
                        <span class="w-5 h-5 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">!</span>
                        {{ $errors->first() }}
                    </div>
                @endif

                @if(session('otp_resent'))
                    <div class="bg-brand-50 text-brand-700 rounded-xl px-3 py-2.5 mb-4 text-xs font-semibold flex items-center gap-2 border border-brand-100">
                        <span class="w-5 h-5 bg-brand-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-3 h-3 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        A new verification code has been sent!
                    </div>
                @endif

                {{-- Google icon + email --}}
                <div class="bg-brand-50/50 border border-brand-100 rounded-xl px-4 py-3 text-center mb-5">
                    <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center mx-auto mb-2.5 shadow-lg border border-gray-100">
                        <svg class="w-6 h-6" viewBox="0 0 24 24">
                            <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 01-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z" fill="#4285F4"/>
                            <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                            <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                            <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                        </svg>
                    </div>
                    <p class="text-gray-600 text-xs font-medium mb-1">We sent a verification code to your Google email</p>
                    <p class="text-brand-700 font-bold text-sm">{{ session('google_otp_email', '***@adssu.edu.ph') }}</p>
                </div>

                {{-- OTP Form --}}
                <form action="{{ route('google.verifyOtp') }}" method="POST" id="otpForm">
                    @csrf
                    <p class="text-gray-700 font-semibold text-xs text-center mb-3">Enter the 6-digit code</p>
                    <div class="flex justify-center gap-1.5 sm:gap-2 mb-5">
                        @for($i = 0; $i < 6; $i++)
                            <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]"
                                class="otp-input w-10 sm:w-11 h-12 sm:h-13 text-center text-lg font-bold text-gray-900 bg-gray-50 border-2 border-gray-200 rounded-xl focus:outline-none transition-all duration-200"
                                data-index="{{ $i }}" autocomplete="off" required>
                        @endfor
                    </div>
                    <input type="hidden" name="otp" id="otpHidden">
                    <button type="submit" id="submitBtn" disabled
                        class="w-full bg-gradient-to-r from-brand-600 to-brand-700 text-white rounded-xl py-3 font-bold text-sm hover:from-brand-700 hover:to-brand-800 transition-all shadow-lg shadow-brand-600/25 hover:-translate-y-0.5 active:translate-y-0 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:translate-y-0">
                        Verify & Complete Sign Up →
                    </button>
                </form>

                {{-- Timer + Resend --}}
                <div class="mt-4 text-center">
                    <p class="text-gray-400 text-[10px] mb-2" id="expiryText">
                        ⏱ Code expires in <span id="countdown" class="font-bold text-brand-600">10:00</span>
                    </p>
                    <form action="{{ route('google.resendOtp') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" id="resendBtn" disabled
                            class="text-brand-600 font-semibold text-xs hover:text-brand-700 transition disabled:text-gray-300 disabled:cursor-not-allowed">
                            <span id="resendText">Resend code in <span id="resendCountdown">60</span>s</span>
                        </button>
                    </form>
                </div>

                <div class="mt-4 pt-3 border-t border-gray-100 text-center">
                    <a href="{{ route('login') }}" class="text-brand-600 font-bold text-sm hover:text-brand-700 transition">← Back to Login</a>
                </div>
            </div>
        </div>

        <p class="text-center text-white/50 text-[10px] mt-4 font-medium">
            &copy; {{ date('Y') }} Agusan Del Sur State University
        </p>
    </div>

    <script>
        const inputs = document.querySelectorAll('.otp-input');
        const hiddenInput = document.getElementById('otpHidden');
        const submitBtn = document.getElementById('submitBtn');

        function updateHidden() {
            let otp = '';
            inputs.forEach(input => otp += input.value);
            hiddenInput.value = otp;
            submitBtn.disabled = otp.length < 6;
        }

        inputs.forEach((input, index) => {
            input.addEventListener('input', (e) => {
                const val = e.target.value.replace(/[^0-9]/g, '');
                e.target.value = val;
                if (val && index < inputs.length - 1) inputs[index + 1].focus();
                updateHidden();
            });
            input.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && !input.value && index > 0) {
                    inputs[index - 1].focus();
                    inputs[index - 1].value = '';
                    updateHidden();
                }
            });
            input.addEventListener('paste', (e) => {
                e.preventDefault();
                const paste = (e.clipboardData || window.clipboardData).getData('text').replace(/[^0-9]/g, '').slice(0, 6);
                paste.split('').forEach((char, i) => { if (inputs[i]) inputs[i].value = char; });
                if (inputs[Math.min(paste.length, 5)]) inputs[Math.min(paste.length, 5)].focus();
                updateHidden();
            });
        });
        if (inputs[0]) inputs[0].focus();

        const expiresAt = {{ session('google_otp_expires_at', 0) }};
        const countdownEl = document.getElementById('countdown');
        const expiryText = document.getElementById('expiryText');
        function updateCountdown() {
            const remaining = expiresAt - Math.floor(Date.now() / 1000);
            if (remaining <= 0) { expiryText.innerHTML = '<span class="text-red-500 font-semibold">⚠️ Code has expired. Please resend.</span>'; return; }
            countdownEl.textContent = `${Math.floor(remaining / 60)}:${(remaining % 60).toString().padStart(2, '0')}`;
            setTimeout(updateCountdown, 1000);
        }
        if (expiresAt > 0) updateCountdown();

        const resendBtn = document.getElementById('resendBtn');
        const resendText = document.getElementById('resendText');
        const resendCountdown = document.getElementById('resendCountdown');
        let resendSeconds = 60;
        function updateResend() {
            resendSeconds--;
            if (resendSeconds <= 0) { resendBtn.disabled = false; resendText.textContent = '🔄 Resend verification code'; return; }
            resendCountdown.textContent = resendSeconds;
            setTimeout(updateResend, 1000);
        }
        updateResend();
    </script>
</body>
</html>
