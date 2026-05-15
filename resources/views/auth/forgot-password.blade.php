<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - ADSSU Online Voting System</title>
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
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-3 relative overflow-hidden antialiased">
    {{-- Background Image --}}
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
                    <h1 class="text-white font-bold text-sm mt-0.5">Reset Password</h1>
                </div>
            </div>

            {{-- Body --}}
            <div class="px-5 py-5">
                @if($errors->any())
                    <div class="bg-red-50 text-red-700 rounded-xl px-3 py-2.5 mb-4 text-xs font-semibold flex items-center gap-2 border border-red-100">
                        <span class="w-5 h-5 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        </span>
                        {{ $errors->first() }}
                    </div>
                @endif

                {{-- Info --}}
                <div class="bg-brand-50/50 border border-brand-100 rounded-xl px-4 py-3 text-center mb-5">
                    <div class="w-12 h-12 bg-gradient-to-br from-brand-500 to-brand-700 rounded-xl flex items-center justify-center mx-auto mb-2.5 shadow-lg shadow-brand-600/20">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                        </svg>
                    </div>
                    <p class="text-gray-600 text-xs font-medium">Enter your registered email address and we'll send you a verification code to reset your password.</p>
                </div>

                {{-- Form --}}
                <form action="{{ route('password.sendOtp') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold text-xs mb-1">Email Address</label>
                        <input type="email" name="email" value="{{ old('email') }}" required
                            class="w-full bg-gray-50 border-2 border-gray-200 rounded-xl px-3 py-2.5 text-sm text-gray-900 focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-3 focus:ring-brand-500/10 transition-all font-medium"
                            placeholder="name@adssu.edu.ph">
                    </div>
                    <button type="submit"
                        class="w-full bg-gradient-to-r from-brand-600 to-brand-700 text-white rounded-xl py-3 font-bold text-sm hover:from-brand-700 hover:to-brand-800 transition-all shadow-lg shadow-brand-600/25 hover:-translate-y-0.5 active:translate-y-0">
                        Send Verification Code →
                    </button>
                </form>

                <div class="mt-4 pt-4 border-t border-gray-100 text-center">
                    <a href="{{ route('login') }}" class="text-brand-600 font-bold text-sm hover:text-brand-700 transition">← Back to Login</a>
                </div>
            </div>
        </div>

        <p class="text-center text-white/50 text-[10px] mt-4 font-medium">
            &copy; {{ date('Y') }} Agusan Del Sur State University
        </p>
    </div>
</body>
</html>
