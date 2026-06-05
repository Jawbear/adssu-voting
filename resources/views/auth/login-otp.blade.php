<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP - ADSSU Online Voting System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: { extend: { fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] }, colors: { brand: { 50: '#ECFDF5', 100: '#D1FAE5', 200: '#A7F3D0', 400: '#34D399', 500: '#10B981', 600: '#059669', 700: '#047857', 800: '#065F46', 900: '#064E3B' }, gold: { 400: '#FBBF24', 500: '#F59E0B', 600: '#D97706' } } } }
        }
    </script>
    <style>
        * { font-family: 'Inter', system-ui, sans-serif; }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .fade-up { animation: fadeUp 0.6s ease-out both; }
        .otp-input { width: 2.8rem; height: 3.2rem; text-align: center; font-size: 1.25rem; font-weight: 700; }
        @media (min-width: 400px) { .otp-input { width: 3.2rem; height: 3.5rem; font-size: 1.5rem; } }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-3 relative overflow-hidden antialiased">
    <div class="fixed inset-0 z-0">
        <img src="/images/background.webp" alt="" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-brand-900/60 backdrop-blur-[2px]"></div>
    </div>

    <div class="relative z-10 w-full max-w-sm fade-up" x-data="otpHandler()">
        <div class="bg-white/95 backdrop-blur-xl rounded-2xl shadow-2xl overflow-hidden border border-white/50">
            <div class="bg-gradient-to-br from-brand-700 via-brand-600 to-brand-800 px-6 py-5 text-center relative overflow-hidden">
                <div class="relative">
                    <img src="/images/logo.jpg" alt="ADSSU Logo" class="w-16 h-16 rounded-full border-3 border-gold-400/50 shadow-xl mx-auto mb-2 object-cover bg-white">
                    <h2 class="text-gold-400 font-extrabold text-base tracking-[0.12em] uppercase">ADSSU</h2>
                    <h1 class="text-white font-bold text-sm mt-0.5">Step 2: Verify OTP</h1>
                </div>
            </div>

            <div class="px-5 py-5">
                <div class="flex items-center justify-center gap-2 mb-4">
                    <span class="w-7 h-7 bg-brand-500 text-white rounded-full flex items-center justify-center text-xs font-bold">✓</span>
                    <div class="h-px w-8 bg-gray-300"></div>
                    <span class="w-7 h-7 bg-brand-500 text-white rounded-full flex items-center justify-center text-xs font-bold">2</span>
                    <div class="h-px w-8 bg-gray-300"></div>
                    <span class="w-7 h-7 bg-gray-200 text-gray-400 rounded-full flex items-center justify-center text-xs font-bold">3</span>
                </div>

                <p class="text-gray-600 text-sm text-center mb-5 font-medium">
                    A 6-digit code was sent to your email. Enter it below.
                </p>

                @if($errors->any())
                    <div class="bg-red-50 text-red-700 rounded-xl px-3 py-2.5 mb-4 text-xs font-semibold flex items-center gap-2 border border-red-100">
                        <span class="w-5 h-5 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">!</span>
                        {{ $errors->first() }}
                    </div>
                @endif

                @if(session('otp_resent'))
                    <div class="bg-brand-50 text-brand-700 rounded-xl px-3 py-2.5 mb-4 text-xs font-semibold flex items-center gap-2 border border-brand-100">
                        <span class="w-5 h-5 bg-brand-100 rounded-full flex items-center justify-center flex-shrink-0">✓</span>
                        New code sent! Check your email.
                    </div>
                @endif

                <form action="{{ route('login.verifyOtp') }}" method="POST" @submit.prevent="submitForm">
                    @csrf
                    <div class="flex justify-center gap-2 mb-4" x-ref="otpContainer">
                        <template x-for="(_, i) in 6" :key="i">
                            <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]"
                                x-ref="otpInputs"
                                @input="handleInput(i, $event)"
                                @keydown.backspace="handleBackspace(i, $event)"
                                @keydown.delete="handleBackspace(i, $event)"
                                @paste="handlePaste($event)"
                                class="otp-input bg-gray-50 border-2 border-gray-200 rounded-xl text-gray-900 focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-3 focus:ring-brand-500/10 transition-all font-bold"
                                :class="{ 'border-brand-500 bg-white ring-3 ring-brand-500/10': focusedIndex === i }"
                                @focus="focusedIndex = i"
                                @blur="focusedIndex = -1"
                                autofocus>
                        </template>
                    </div>

                    <input type="hidden" name="otp" x-model="fullOtp">

                    <button type="submit"
                        :disabled="fullOtp.length !== 6 || submitting"
                        class="w-full bg-gradient-to-r from-brand-600 to-brand-700 text-white rounded-xl py-3 font-bold text-sm hover:from-brand-700 hover:to-brand-800 transition-all shadow-lg shadow-brand-600/25 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:translate-y-0 hover:-translate-y-0.5 active:translate-y-0">
                        <span x-show="!submitting">Verify & Continue →</span>
                        <span x-show="submitting" x-cloak>Verifying...</span>
                    </button>
                </form>

                <form action="{{ route('login.resendOtp') }}" method="POST" class="mt-4 text-center">
                    @csrf
                    <button type="submit" class="text-brand-600 text-sm font-bold hover:text-brand-700 transition">
                        Resend code
                    </button>
                </form>

                <div class="mt-4 pt-3 border-t border-gray-100 text-center">
                    <a href="{{ route('login') }}" class="text-gray-500 text-xs font-medium hover:text-red-600 transition">← Cancel & go back to login</a>
                </div>
            </div>
        </div>

        <p class="text-center text-white/50 text-[10px] mt-4 font-medium">
            &copy; {{ date('Y') }} Agusan Del Sur State University
        </p>
    </div>

    <script>
        function otpHandler() {
            return {
                fullOtp: '',
                focusedIndex: 0,
                submitting: false,
                init() {
                    this.$nextTick(() => {
                        const inputs = this.$refs.otpContainer.querySelectorAll('input');
                        if (inputs[0]) inputs[0].focus();
                    });
                },
                handleInput(index, event) {
                    const input = event.target;
                    const value = input.value.replace(/[^0-9]/g, '');
                    input.value = value;
                    this.updateFullOtp();
                    if (value && index < 5) {
                        const inputs = this.$refs.otpContainer.querySelectorAll('input');
                        inputs[index + 1].focus();
                    }
                },
                handleBackspace(index, event) {
                    const input = event.target;
                    if (!input.value && index > 0) {
                        const inputs = this.$refs.otpContainer.querySelectorAll('input');
                        inputs[index - 1].focus();
                        inputs[index - 1].value = '';
                        this.updateFullOtp();
                    } else if (input.value) {
                        input.value = '';
                        this.updateFullOtp();
                    }
                },
                handlePaste(event) {
                    event.preventDefault();
                    const paste = (event.clipboardData || window.clipboardData).getData('text').replace(/[^0-9]/g, '');
                    const inputs = this.$refs.otpContainer.querySelectorAll('input');
                    for (let i = 0; i < Math.min(paste.length, 6); i++) {
                        inputs[i].value = paste[i];
                    }
                    this.updateFullOtp();
                    if (paste.length < 6) {
                        inputs[paste.length].focus();
                    } else {
                        inputs[5].focus();
                    }
                },
                updateFullOtp() {
                    const inputs = this.$refs.otpContainer.querySelectorAll('input');
                    this.fullOtp = Array.from(inputs).map(i => i.value).join('');
                },
                async submitForm() {
                    if (this.fullOtp.length !== 6 || this.submitting) return;
                    this.submitting = true;
                    document.querySelector('form[action$="verify-otp"]').submit();
                }
            }
        }
    </script>
</body>
</html>
