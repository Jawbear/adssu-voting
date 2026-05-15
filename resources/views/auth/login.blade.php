<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ADSSU Online Voting System</title>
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
                    <h1 class="text-white font-bold text-sm mt-0.5">Online Voting System</h1>
                </div>
            </div>

            {{-- Body --}}
            <div class="px-5 py-5">
                @if($errors->any())
                    <div class="bg-red-50 text-red-700 rounded-xl px-3 py-2.5 mb-4 text-xs font-semibold flex items-center gap-2 border border-red-100">
                        <span class="w-5 h-5 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg></span>
                        {{ $errors->first() }}
                    </div>
                @endif

                @if(session('success'))
                    <div class="bg-brand-50 text-brand-700 rounded-xl px-3 py-2.5 mb-4 text-xs font-semibold flex items-center gap-2 border border-brand-100">
                        <span class="w-5 h-5 bg-brand-100 rounded-full flex items-center justify-center flex-shrink-0"><svg class="w-3 h-3 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg></span>
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Login Form --}}
                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="block text-gray-700 font-semibold text-xs mb-1">Username</label>
                        <input type="text" name="username" value="{{ old('username') }}" required
                            class="w-full bg-gray-50 border-2 border-gray-200 rounded-xl px-3 py-2.5 text-sm text-gray-900 focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-3 focus:ring-brand-500/10 transition-all font-medium"
                            placeholder="Enter your username">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 font-semibold text-xs mb-1">Password</label>
                        <input type="password" name="password" required
                            class="w-full bg-gray-50 border-2 border-gray-200 rounded-xl px-3 py-2.5 text-sm text-gray-900 focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-3 focus:ring-brand-500/10 transition-all font-medium"
                            placeholder="Enter your password">
                    </div>
                    <button type="submit"
                        class="w-full bg-gradient-to-r from-brand-600 to-brand-700 text-white rounded-xl py-3 font-bold text-sm hover:from-brand-700 hover:to-brand-800 transition-all shadow-lg shadow-brand-600/25 hover:-translate-y-0.5 active:translate-y-0">
                        Sign In →
                    </button>
                </form>

                {{-- Forgot Password --}}
                <div class="text-right mt-2">
                    <a href="{{ route('password.forgot') }}" class="text-brand-600 text-xs font-semibold hover:text-brand-700 transition">Forgot Password?</a>
                </div>

                {{-- Divider --}}
                <div class="flex items-center gap-3 my-4">
                    <div class="flex-1 h-px bg-gray-200"></div>
                    <span class="text-gray-400 text-[10px] font-bold uppercase tracking-wider">or</span>
                    <div class="flex-1 h-px bg-gray-200"></div>
                </div>

                {{-- Google Sign In --}}
                <a href="{{ route('google.redirect') }}"
                    class="w-full flex items-center justify-center gap-2.5 bg-white border-2 border-gray-200 rounded-xl py-2.5 font-semibold text-sm text-gray-700 hover:bg-gray-50 hover:border-gray-300 hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 active:translate-y-0">
                    <svg class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 01-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z" fill="#4285F4"/>
                        <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                        <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                        <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                    </svg>
                    <span>Sign in with Google</span>
                </a>

                <p class="text-center text-brand-700 text-[10px] font-semibold mt-3 bg-brand-50/50 rounded-lg px-3 py-2 border border-brand-100">
                    <svg class="w-3 h-3 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg> Students: Use your <strong>@adssu.edu.ph</strong> Google account
                </p>

                {{-- Register Button --}}
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <p class="text-center text-gray-500 text-[10px] font-medium mb-2">Don't have an account?</p>
                    <a href="https://adssuvoting.me/register"
                        class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-brand-50 to-brand-100/80 border-2 border-brand-200 rounded-xl py-2.5 font-semibold text-sm text-brand-700 hover:from-brand-100 hover:to-brand-200/80 hover:border-brand-300 hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 active:translate-y-0">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                        </svg>
                        <span>Create Account</span>
                    </a>
                </div>
            </div>
        </div>

        <p class="text-center text-white/50 text-[10px] mt-4 font-medium">
            &copy; {{ date('Y') }} Agusan Del Sur State University
        </p>
    </div>
</body>
</html>
