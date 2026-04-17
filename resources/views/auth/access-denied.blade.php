<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Access Denied - ADSSU Online Voting System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: { fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] }, colors: { brand: { 50: '#ECFDF5', 600: '#059669', 700: '#047857', 800: '#065F46', 900: '#064E3B' }, gold: { 400: '#FBBF24', 500: '#F59E0B' } } } }
        }
    </script>
    <style>
        * { font-family: 'Inter', system-ui, sans-serif; }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes shake { 0%, 100% { transform: translateX(0); } 10%, 30%, 50%, 70%, 90% { transform: translateX(-4px); } 20%, 40%, 60%, 80% { transform: translateX(4px); } }
        @keyframes blob { 0%, 100% { border-radius: 60% 40% 30% 70%/60% 30% 70% 40%; } 50% { border-radius: 30% 60% 70% 40%/50% 60% 30% 60%; } }
        .fade-up { animation: fadeUp 0.6s ease-out both; }
        .shake { animation: shake 0.6s ease-in-out; }
        .blob { animation: blob 8s ease-in-out infinite; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-red-900 via-red-800 to-red-900 flex items-center justify-center p-4 relative overflow-hidden antialiased">
    <div class="absolute top-[-20%] left-[-10%] w-[500px] h-[500px] bg-red-600/20 rounded-full blur-3xl blob"></div>
    <div class="absolute bottom-[-20%] right-[-10%] w-[400px] h-[400px] bg-red-400/10 rounded-full blur-3xl blob" style="animation-delay: -4s"></div>

    <div class="relative z-10 w-full max-w-md fade-up">
        <div class="bg-white/95 backdrop-blur-xl rounded-3xl shadow-2xl overflow-hidden border border-white/50">
            {{-- Header --}}
            <div class="bg-gradient-to-br from-red-700 via-red-600 to-red-800 px-8 py-10 text-center">
                <div class="w-20 h-20 bg-white/15 backdrop-blur-sm rounded-2xl flex items-center justify-center text-5xl mx-auto mb-4 border-2 border-red-300/30 shadow-xl shake">
                    <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                </div>
                <h1 class="text-white font-extrabold text-xl">Access Denied</h1>
                <p class="text-red-200 text-sm mt-2 font-medium">Unauthorized Email Domain</p>
            </div>

            {{-- Body --}}
            <div class="px-8 py-8 text-center">
                <div class="bg-red-50 border-2 border-red-200 rounded-2xl p-5 mb-6">
                    <p class="text-red-800 font-semibold text-sm leading-relaxed">
                        Only institutional email addresses ending in <strong class="text-red-600">@adssu.edu.ph</strong> are allowed to access this system.
                    </p>
                    @if(session('denied_email'))
                        <div class="mt-3 pt-3 border-t border-red-200">
                            <p class="text-red-500 text-xs font-medium">Attempted login with:</p>
                            <p class="text-red-700 font-bold text-sm mt-1">{{ session('denied_email') }}</p>
                        </div>
                    @endif
                </div>

                <div class="bg-gray-50 rounded-2xl p-5 mb-6 text-left">
                    <h3 class="text-gray-800 font-bold text-sm mb-3"><svg class="w-4 h-4 inline-block text-brand-600 -mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg> Accepted email format:</h3>
                    <div class="bg-brand-50 border border-brand-600/20 rounded-xl px-4 py-2.5 mb-3">
                        <code class="text-brand-700 font-bold text-sm">yourname@adssu.edu.ph</code>
                    </div>
                    <h3 class="text-gray-800 font-bold text-sm mb-3"><svg class="w-4 h-4 inline-block text-red-500 -mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg> Not accepted:</h3>
                    <div class="space-y-2">
                        <div class="bg-red-50 border border-red-200 rounded-xl px-4 py-2.5">
                            <code class="text-red-600 font-bold text-sm">yourname@gmail.com</code>
                        </div>
                        <div class="bg-red-50 border border-red-200 rounded-xl px-4 py-2.5">
                            <code class="text-red-600 font-bold text-sm">yourname@yahoo.com</code>
                        </div>
                    </div>
                </div>

                <a href="{{ route('login') }}"
                    class="inline-block w-full bg-gradient-to-r from-brand-600 to-brand-700 text-white rounded-2xl py-4 font-bold text-sm hover:from-brand-700 hover:to-brand-800 transition-all shadow-lg shadow-brand-600/25 hover:-translate-y-0.5 active:translate-y-0">
                    ← Back to Login
                </a>
            </div>
        </div>

        <p class="text-center text-red-400/60 text-xs mt-6 font-medium">
            &copy; {{ date('Y') }} Agusan Del Sur State University
        </p>
    </div>
</body>
</html>
