<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - ADSSU Online Voting System</title>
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
        [x-cloak] { display: none !important; }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes blob { 0%, 100% { border-radius: 60% 40% 30% 70%/60% 30% 70% 40%; } 50% { border-radius: 30% 60% 70% 40%/50% 60% 30% 60%; } }
        .fade-up { animation: fadeUp 0.6s ease-out both; }
        .blob { animation: blob 8s ease-in-out infinite; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-brand-900 via-brand-800 to-brand-900 flex items-center justify-center p-4 relative overflow-hidden antialiased">
    <div class="absolute top-[-20%] left-[-10%] w-[500px] h-[500px] bg-brand-600/20 rounded-full blur-3xl blob"></div>
    <div class="absolute bottom-[-20%] right-[-10%] w-[400px] h-[400px] bg-gold-500/10 rounded-full blur-3xl blob" style="animation-delay: -4s"></div>

    <div class="relative z-10 w-full max-w-lg fade-up" x-data="{ method: null }">
        <div class="bg-white/95 backdrop-blur-xl rounded-3xl shadow-2xl overflow-hidden border border-white/50">
            {{-- Header --}}
            <div class="bg-gradient-to-br from-brand-700 via-brand-600 to-brand-800 px-8 py-8 text-center relative">
                <img src="/images/logo.jpg" alt="ADSSU Logo" class="w-20 h-20 rounded-full border-4 border-gold-400/50 shadow-2xl mx-auto mb-3 object-cover bg-white">
                <h2 class="text-gold-400 font-extrabold text-lg tracking-[0.15em] uppercase">ADSSU</h2>
                <h1 class="text-white font-bold text-base mt-1">Voter Registration</h1>
            </div>

            {{-- Body --}}
            <div class="px-8 py-7">
                @if($errors->any())
                    <div class="bg-red-50 text-red-700 rounded-2xl px-4 py-3 mb-5 text-sm font-semibold flex items-center gap-2 border border-red-100">
                        <span class="w-6 h-6 bg-red-100 rounded-full flex items-center justify-center text-xs flex-shrink-0">!</span>
                        {{ $errors->first() }}
                    </div>
                @endif

                {{-- Domain notice --}}
                <div class="bg-brand-50/50 border border-brand-100 rounded-xl px-4 py-3 text-center mb-6">
                    <p class="text-brand-700 text-xs font-semibold">
                        🎓 Only <strong>@adssu.edu.ph</strong> institutional emails are allowed
                    </p>
                </div>

                {{-- Method Selection --}}
                <div x-show="!method" x-cloak:false class="space-y-3">
                    <p class="text-gray-600 text-sm font-semibold text-center mb-4">Choose your registration method:</p>

                    {{-- Google Option --}}
                    <a href="{{ route('google.redirect') }}"
                        class="w-full flex items-center gap-4 bg-white border-2 border-gray-200 rounded-2xl p-4 hover:bg-gray-50 hover:border-gray-300 hover:shadow-lg transition-all duration-200 hover:-translate-y-0.5 active:translate-y-0 group">
                        <div class="w-12 h-12 bg-gray-50 rounded-xl flex items-center justify-center flex-shrink-0 group-hover:bg-white transition border border-gray-100">
                            <svg class="w-6 h-6" viewBox="0 0 24 24">
                                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 01-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z" fill="#4285F4"/>
                                <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                                <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                                <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-bold text-gray-800 text-sm">Connect with Google</h3>
                            <p class="text-gray-400 text-xs mt-0.5">Fast & automatic using your school account</p>
                        </div>
                        <span class="text-brand-600 font-bold text-xs bg-brand-50 px-3 py-1.5 rounded-lg">Recommended</span>
                    </a>

                    {{-- Manual Option --}}
                    <button @click="method = 'manual'"
                        class="w-full flex items-center gap-4 bg-white border-2 border-gray-200 rounded-2xl p-4 hover:bg-gray-50 hover:border-gray-300 hover:shadow-lg transition-all duration-200 hover:-translate-y-0.5 active:translate-y-0 group text-left">
                        <div class="w-12 h-12 bg-gray-50 rounded-xl flex items-center justify-center flex-shrink-0 text-xl group-hover:bg-white transition border border-gray-100">
                            📝
                        </div>
                        <div class="flex-1">
                            <h3 class="font-bold text-gray-800 text-sm">Manual Registration</h3>
                            <p class="text-gray-400 text-xs mt-0.5">Fill up the form with your details</p>
                        </div>
                        <svg class="w-5 h-5 text-gray-300 group-hover:text-gray-500 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>

                {{-- Manual Registration Form --}}
                <div x-show="method === 'manual'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                    <button @click="method = null" class="flex items-center gap-2 text-brand-600 font-semibold text-sm mb-5 hover:text-brand-700 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        Choose another method
                    </button>

                    <form action="{{ route('register') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold text-sm mb-1.5">Full Name</label>
                            <input type="text" name="full_name" value="{{ old('full_name') }}" required placeholder="Juan Dela Cruz"
                                class="w-full bg-gray-50 border-2 border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 transition-all font-medium">
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-4">
                            <div>
                                <label class="block text-gray-700 font-semibold text-sm mb-1.5">Student ID</label>
                                <input type="text" name="student_id" value="{{ old('student_id') }}" placeholder="M-2024-00123"
                                    class="w-full bg-gray-50 border-2 border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 transition-all font-medium">
                            </div>
                            <div>
                                <label class="block text-gray-700 font-semibold text-sm mb-1.5">School Email</label>
                                <input type="email" name="email" value="{{ old('email') }}" required placeholder="name@adssu.edu.ph"
                                    class="w-full bg-gray-50 border-2 border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 transition-all font-medium">
                            </div>
                        </div>

                        {{-- Program Selection (one-time) --}}
                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold text-sm mb-1.5">Program / Course</label>
                            <select name="program_id" required
                                class="w-full bg-gray-50 border-2 border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 transition-all font-medium">
                                <option value="">— Select your program —</option>
                                @php $currentCollege = ''; @endphp
                                @foreach($programs as $program)
                                    @if($currentCollege !== $program->college)
                                        @if($currentCollege !== '') </optgroup> @endif
                                        @php $currentCollege = $program->college; @endphp
                                        <optgroup label="{{ $program->college }}">
                                    @endif
                                    <option value="{{ $program->id }}" {{ old('program_id') == $program->id ? 'selected' : '' }}>{{ $program->abbreviation }} — {{ $program->name }}</option>
                                @endforeach
                                @if($currentCollege !== '') </optgroup> @endif
                            </select>
                            <p class="text-amber-600 text-xs mt-1 font-semibold">⚠️ You can only set this once. Choose carefully.</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-5">
                            <div>
                                <label class="block text-gray-700 font-semibold text-sm mb-1.5">Username</label>
                                <input type="text" name="username" value="{{ old('username') }}" required placeholder="Choose a username"
                                    class="w-full bg-gray-50 border-2 border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 transition-all font-medium">
                            </div>
                            <div>
                                <label class="block text-gray-700 font-semibold text-sm mb-1.5">Password</label>
                                <input type="password" name="password" required placeholder="Min 8 characters"
                                    class="w-full bg-gray-50 border-2 border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 transition-all font-medium">
                            </div>
                        </div>

                        <div class="bg-amber-50 border border-amber-200 rounded-xl px-4 py-3 mb-5">
                            <p class="text-amber-700 text-xs font-semibold">⚠️ Only <strong>@adssu.edu.ph</strong> emails are accepted. Personal emails (Gmail, Yahoo, etc.) will be rejected.</p>
                        </div>

                        <button type="submit" class="w-full bg-gradient-to-r from-brand-600 to-brand-700 text-white rounded-2xl py-3.5 font-bold text-sm hover:from-brand-700 hover:to-brand-800 transition-all shadow-lg shadow-brand-600/25 hover:shadow-brand-600/40 hover:-translate-y-0.5 active:translate-y-0">
                            Complete Registration →
                        </button>
                    </form>
                </div>

                <div class="mt-5 pt-4 border-t border-gray-100 text-center">
                    <a href="{{ route('login') }}" class="text-brand-600 font-bold text-sm hover:text-brand-700 transition">← Back to Login</a>
                </div>
            </div>
        </div>

        <p class="text-center text-brand-400/60 text-xs mt-6 font-medium">
            &copy; {{ date('Y') }} Agusan Del Sur State University
        </p>
    </div>
</body>
</html>
