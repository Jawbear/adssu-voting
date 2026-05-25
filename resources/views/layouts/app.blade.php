<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="ADSSU Online Voting System - Agusan del Sur State University">
    <title>@yield('title', 'ADSSU Online Voting System')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] },
                    colors: {
                        brand: { 50: '#ECFDF5', 100: '#D1FAE5', 200: '#A7F3D0', 300: '#6EE7B7', 400: '#34D399', 500: '#10B981', 600: '#059669', 700: '#047857', 800: '#065F46', 900: '#064E3B' },
                        gold: { 50: '#FFFBEB', 100: '#FEF3C7', 200: '#FDE68A', 300: '#FCD34D', 400: '#FBBF24', 500: '#F59E0B', 600: '#D97706' },
                        dark: { 50: '#F9FAFB', 100: '#F3F4F6', 200: '#E5E7EB', 300: '#D1D5DB', 400: '#9CA3AF', 500: '#6B7280', 600: '#4B5563', 700: '#374151', 800: '#1F2937', 900: '#111827', 950: '#030712' },
                    },
                    boxShadow: {
                        'glass': '0 8px 32px rgba(0,0,0,0.08)',
                        'glass-lg': '0 16px 48px rgba(0,0,0,0.12)',
                        'glow': '0 0 20px rgba(16,185,129,0.15)',
                        'glow-gold': '0 0 20px rgba(245,158,11,0.2)',
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        * { font-family: 'Inter', system-ui, sans-serif; }
        [x-cloak] { display: none !important; }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes slideDown { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
        .fade-up { animation: fadeUp 0.5s ease-out both; }
        .fade-up-delay-1 { animation: fadeUp 0.5s ease-out 0.1s both; }
        .fade-up-delay-2 { animation: fadeUp 0.5s ease-out 0.2s both; }
        .fade-up-delay-3 { animation: fadeUp 0.5s ease-out 0.3s both; }
        .slide-down { animation: slideDown 0.3s ease-out both; }
        .btn-lift { transition: all 0.2s ease; }
        .btn-lift:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
        .btn-lift:active { transform: translateY(0); }
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-4px); box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
        .progress-bar { transition: width 1s cubic-bezier(0.4, 0, 0.2, 1); }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #D1D5DB; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #9CA3AF; }

        /* ═══ PAGE LOADER STYLES ═══ */
        @keyframes loaderPulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.08); opacity: 0.85; }
        }
        @keyframes loaderSpin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        @keyframes loaderProgress {
            0% { width: 0%; }
            20% { width: 25%; }
            50% { width: 60%; }
            80% { width: 85%; }
            100% { width: 100%; }
        }
        @keyframes loaderFadeOut {
            0% { opacity: 1; }
            100% { opacity: 0; visibility: hidden; }
        }
        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }
        #page-loader {
            position: fixed;
            inset: 0;
            z-index: 99999;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #064E3B 0%, #047857 40%, #065F46 70%, #064E3B 100%);
            transition: opacity 0.4s ease, visibility 0.4s ease;
        }
        #page-loader.loader-hidden {
            animation: loaderFadeOut 0.4s ease forwards;
            pointer-events: none;
        }
        #page-loader .loader-logo {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            border: 3px solid rgba(251, 191, 36, 0.4);
            box-shadow: 0 0 30px rgba(16, 185, 129, 0.3), 0 0 60px rgba(16, 185, 129, 0.1);
            animation: loaderPulse 1.8s ease-in-out infinite;
            object-fit: cover;
            background: white;
        }
        #page-loader .loader-ring {
            position: absolute;
            width: 96px;
            height: 96px;
            border: 3px solid transparent;
            border-top-color: #34D399;
            border-right-color: #34D399;
            border-radius: 50%;
            animation: loaderSpin 1s linear infinite;
        }
        #page-loader .loader-text {
            margin-top: 32px;
            color: rgba(255,255,255,0.9);
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }
        #page-loader .loader-bar-track {
            margin-top: 16px;
            width: 180px;
            height: 3px;
            background: rgba(255,255,255,0.15);
            border-radius: 10px;
            overflow: hidden;
        }
        #page-loader .loader-bar-fill {
            height: 100%;
            border-radius: 10px;
            background: linear-gradient(90deg, #34D399, #FBBF24, #34D399);
            background-size: 200% 100%;
            animation: loaderProgress 1.8s ease-in-out, shimmer 1.5s linear infinite;
        }
        /* Slim top navigation progress bar */
        #nav-progress {
            position: fixed;
            top: 0;
            left: 0;
            height: 3px;
            background: linear-gradient(90deg, #34D399, #FBBF24, #34D399);
            background-size: 200% 100%;
            animation: shimmer 1.5s linear infinite;
            z-index: 99998;
            transition: width 0.3s ease;
            border-radius: 0 2px 2px 0;
            box-shadow: 0 0 8px rgba(52, 211, 153, 0.5);
            display: none;
        }

        /* ── Print-only elements: hidden on screen ── */
        .print-header, .print-stats-table, .print-position-block, .print-footer-section { display: none !important; }

        @media print {
            /* Hide loader on print */
            #page-loader, #nav-progress { display: none !important; }

            /* Show print elements */
            .print-header, .print-stats-table, .print-position-block, .print-footer-section { display: block !important; }
            .print-signatures { display: flex !important; }

            /* Hide screen-only elements */
            .no-print { display: none !important; }

            /* Reset body */
            body, body[x-data] {
                background: white !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            /* Hide background overlay */
            body > div.fixed,
            div.fixed.inset-0 {
                display: none !important;
            }

            /* Hide sidebar (desktop + mobile) */
            aside, aside.hidden, aside[x-show] {
                display: none !important;
            }

            /* Hide mobile topbar */
            div.lg\\:hidden.fixed {
                display: none !important;
            }

            /* Hide footer */
            footer {
                display: none !important;
            }

            /* Reset main layout — remove sidebar margin */
            div.flex-1.lg\\:ml-\\[260px\\] {
                margin-left: 0 !important;
                padding: 0 !important;
            }

            /* Reset content containers */
            main {
                padding: 0 !important;
            }
            .max-w-6xl {
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            /* Page settings */
            @page {
                size: A4 portrait;
                margin: 10mm 12mm;
            }
        }
        ::selection { background: #D1FAE5; color: #064E3B; }
    </style>
</head>
<body class="bg-dark-50 min-h-screen antialiased" x-data="{ sidebarOpen: false }">
    {{-- ═══ PAGE LOADER OVERLAY ═══ --}}
    <div id="page-loader" class="no-print">
        <div style="position: relative; display: flex; align-items: center; justify-content: center;">
            <div class="loader-ring"></div>
            <img src="/images/logo.jpg" alt="ADSSU" class="loader-logo">
        </div>
        <p class="loader-text">Loading</p>
        <div class="loader-bar-track">
            <div class="loader-bar-fill"></div>
        </div>
    </div>
    {{-- Slim nav progress bar for link navigations --}}
    <div id="nav-progress" class="no-print"></div>
    {{-- Background Image (consistent with login) --}}
    @php
        $bgs = ['/images/bg2.webp', '/images/bg3.webp', '/images/bg4.webp', '/images/background.webp'];
        $bg = $bgs[array_rand($bgs)];
    @endphp
    <div class="fixed inset-0 z-0">
        <img src="{{ $bg }}" alt="" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-brand-900/70 backdrop-blur-[2px]"></div>
    </div>

    <div class="flex min-h-screen relative z-10">

        {{-- ═══ LEFT SIDEBAR ═══ --}}
        {{-- Desktop sidebar --}}
        <aside class="hidden lg:flex lg:flex-col lg:w-[260px] bg-gradient-to-b from-brand-900 via-brand-800 to-brand-900 text-white fixed inset-y-0 left-0 z-40 no-print">
            {{-- Brand --}}
            <div class="px-5 py-6 border-b border-white/10">
                <div class="flex items-center gap-3">
                    <img src="/images/logo.jpg" alt="ADSSU Logo" class="w-11 h-11 rounded-full border-2 border-gold-400/50 shadow-lg object-cover bg-white">
                    <div>
                        <p class="text-brand-300 text-[9px] font-bold tracking-[0.2em] uppercase">Agusan Del Sur State University</p>
                        <h1 class="text-white text-sm font-bold leading-tight">Online Voting System</h1>
                    </div>
                </div>
            </div>

            {{-- Navigation --}}
            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                <p class="px-3 text-[10px] font-bold uppercase tracking-[0.15em] text-brand-400/60 mb-2">Menu</p>

                @if(auth()->user()->isAdminOrAbove())
                    <a href="{{ route('elections.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200
                        {{ request()->routeIs('elections.*') && !request()->routeIs('elections.vote') ? 'bg-white/15 text-white shadow-lg shadow-black/10' : 'text-brand-200 hover:bg-white/10 hover:text-white' }}">
                        <span class="w-8 h-8 rounded-lg {{ request()->routeIs('elections.*') && !request()->routeIs('elections.vote') ? 'bg-brand-500' : 'bg-white/10' }} flex items-center justify-center"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg></span>
                        Elections
                    </a>
                @endif

                @if(auth()->user()->isVoter())
                    <a href="{{ route('elections.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200
                        {{ request()->routeIs('elections.*') ? 'bg-white/15 text-white shadow-lg shadow-black/10' : 'text-brand-200 hover:bg-white/10 hover:text-white' }}">
                        <span class="w-8 h-8 rounded-lg {{ request()->routeIs('elections.*') ? 'bg-brand-500' : 'bg-white/10' }} flex items-center justify-center"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></span>
                        Vote Now
                    </a>
                @endif

                @if(auth()->user()->isSuperAdmin())
                    <a href="{{ route('users.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200
                        {{ request()->routeIs('users.*') ? 'bg-white/15 text-white shadow-lg shadow-black/10' : 'text-brand-200 hover:bg-white/10 hover:text-white' }}">
                        <span class="w-8 h-8 rounded-lg {{ request()->routeIs('users.*') ? 'bg-brand-500' : 'bg-white/10' }} flex items-center justify-center"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg></span>
                        Users
                    </a>
                @endif

                <a href="{{ route('results.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200
                    {{ request()->routeIs('results.*') ? 'bg-white/15 text-white shadow-lg shadow-black/10' : 'text-brand-200 hover:bg-white/10 hover:text-white' }}">
                    <span class="w-8 h-8 rounded-lg {{ request()->routeIs('results.*') ? 'bg-brand-500' : 'bg-white/10' }} flex items-center justify-center"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg></span>
                    Results
                </a>

                @if(auth()->user()->isAdminOrAbove())
                    <a href="{{ route('audit-logs.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200
                        {{ request()->routeIs('audit-logs.*') ? 'bg-white/15 text-white shadow-lg shadow-black/10' : 'text-brand-200 hover:bg-white/10 hover:text-white' }}">
                        <span class="w-8 h-8 rounded-lg {{ request()->routeIs('audit-logs.*') ? 'bg-brand-500' : 'bg-white/10' }} flex items-center justify-center"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg></span>
                        Audit Logs
                    </a>
                @endif

                <p class="px-3 text-[10px] font-bold uppercase tracking-[0.15em] text-brand-400/60 mb-2 mt-5">Account</p>
                <a href="{{ route('profile.show') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200
                    {{ request()->routeIs('profile.*') ? 'bg-white/15 text-white shadow-lg shadow-black/10' : 'text-brand-200 hover:bg-white/10 hover:text-white' }}">
                    <span class="w-8 h-8 rounded-lg {{ request()->routeIs('profile.*') ? 'bg-brand-500' : 'bg-white/10' }} flex items-center justify-center"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg></span>
                    My Profile
                </a>
            </nav>

            {{-- User Info + Sign Out --}}
            <div class="border-t border-white/10">
                <div class="px-5 py-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-brand-400 to-brand-600 flex items-center justify-center text-white text-sm font-bold shadow-md">
                            {{ strtoupper(substr(auth()->user()->full_name, 0, 1)) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-white text-sm font-semibold truncate">{{ auth()->user()->full_name }}</p>
                            <p class="text-brand-300 text-[11px] font-medium">{{ ucwords(str_replace('_', ' ', auth()->user()->role)) }}</p>
                        </div>
                    </div>
                </div>
                <div class="px-3 pb-4">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold text-red-300 hover:bg-red-500/15 hover:text-red-200 transition-all duration-200">
                            <span class="w-8 h-8 rounded-lg bg-red-500/10 flex items-center justify-center"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg></span>
                            Sign Out
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- Mobile top bar --}}
        <div class="lg:hidden fixed top-0 left-0 right-0 z-40 bg-gradient-to-r from-brand-800 to-brand-700 shadow-xl no-print">
            <div class="flex items-center justify-between px-4 h-14">
                <div class="flex items-center gap-3">
                    <img src="/images/logo.jpg" alt="ADSSU" class="w-8 h-8 rounded-full border border-gold-400/50 object-cover bg-white">
                    <h1 class="text-white text-sm font-bold">ADSSU Voting</h1>
                </div>
                <button @click="sidebarOpen = !sidebarOpen" class="bg-white/10 text-white p-2 rounded-xl border border-white/10">
                    <svg x-show="!sidebarOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg x-show="sidebarOpen" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>

        {{-- Mobile sidebar overlay --}}
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="lg:hidden fixed inset-0 z-40 bg-black/50 backdrop-blur-sm" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"></div>

        {{-- Mobile sidebar drawer --}}
        <aside x-show="sidebarOpen" x-cloak class="lg:hidden fixed inset-y-0 left-0 z-50 w-[280px] bg-gradient-to-b from-brand-900 via-brand-800 to-brand-900 text-white shadow-2xl no-print flex flex-col"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full">
            {{-- Brand --}}
            <div class="px-5 py-5 border-b border-white/10 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <img src="/images/logo.jpg" alt="ADSSU" class="w-10 h-10 rounded-full border-2 border-gold-400/50 object-cover bg-white">
                    <div>
                        <p class="text-brand-300 text-[9px] font-bold tracking-[0.15em] uppercase">ADSSU</p>
                        <h1 class="text-white text-sm font-bold">Online Voting</h1>
                    </div>
                </div>
                <button @click="sidebarOpen = false" class="text-white/60 hover:text-white p-1"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
            </div>

            {{-- Mobile Nav --}}
            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                @if(auth()->user()->isAdminOrAbove())
                    <a href="{{ route('elections.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition
                        {{ request()->routeIs('elections.*') ? 'bg-white/15 text-white' : 'text-brand-200 hover:bg-white/10' }}">
                        <span class="w-8 h-8 rounded-lg {{ request()->routeIs('elections.*') ? 'bg-brand-500' : 'bg-white/10' }} flex items-center justify-center"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg></span>
                        Elections
                    </a>
                @endif
                @if(auth()->user()->isVoter())
                    <a href="{{ route('elections.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition
                        {{ request()->routeIs('elections.*') ? 'bg-white/15 text-white' : 'text-brand-200 hover:bg-white/10' }}">
                        <span class="w-8 h-8 rounded-lg {{ request()->routeIs('elections.*') ? 'bg-brand-500' : 'bg-white/10' }} flex items-center justify-center"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></span>
                        Vote Now
                    </a>
                @endif
                @if(auth()->user()->isSuperAdmin())
                    <a href="{{ route('users.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition
                        {{ request()->routeIs('users.*') ? 'bg-white/15 text-white' : 'text-brand-200 hover:bg-white/10' }}">
                        <span class="w-8 h-8 rounded-lg {{ request()->routeIs('users.*') ? 'bg-brand-500' : 'bg-white/10' }} flex items-center justify-center"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg></span>
                        Users
                    </a>
                @endif
                <a href="{{ route('results.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition
                    {{ request()->routeIs('results.*') ? 'bg-white/15 text-white' : 'text-brand-200 hover:bg-white/10' }}">
                    <span class="w-8 h-8 rounded-lg {{ request()->routeIs('results.*') ? 'bg-brand-500' : 'bg-white/10' }} flex items-center justify-center"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg></span>
                    Results
                </a>
                @if(auth()->user()->isAdminOrAbove())
                    <a href="{{ route('audit-logs.index') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition
                        {{ request()->routeIs('audit-logs.*') ? 'bg-white/15 text-white' : 'text-brand-200 hover:bg-white/10' }}">
                        <span class="w-8 h-8 rounded-lg {{ request()->routeIs('audit-logs.*') ? 'bg-brand-500' : 'bg-white/10' }} flex items-center justify-center"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg></span>
                        Audit Logs
                    </a>
                @endif
                <a href="{{ route('profile.show') }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition
                    {{ request()->routeIs('profile.*') ? 'bg-white/15 text-white' : 'text-brand-200 hover:bg-white/10' }}">
                    <span class="w-8 h-8 rounded-lg {{ request()->routeIs('profile.*') ? 'bg-brand-500' : 'bg-white/10' }} flex items-center justify-center"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg></span>
                    My Profile
                </a>
            </nav>

            {{-- User Info + Mobile Sign Out --}}
            <div class="border-t border-white/10">
                <div class="px-5 py-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-brand-400 to-brand-600 flex items-center justify-center text-white font-bold shadow-md">
                            {{ strtoupper(substr(auth()->user()->full_name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="text-white text-sm font-semibold">{{ auth()->user()->full_name }}</p>
                            <p class="text-brand-300 text-xs">{{ ucwords(str_replace('_', ' ', auth()->user()->role)) }}</p>
                        </div>
                    </div>
                </div>
                <div class="px-3 pb-4">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold text-red-300 hover:bg-red-500/15 transition">
                            <span class="w-8 h-8 rounded-lg bg-red-500/10 flex items-center justify-center"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg></span>
                            Sign Out
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- ═══ MAIN CONTENT ═══ --}}
        <div class="flex-1 lg:ml-[260px] flex flex-col min-h-screen relative">
            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="px-4 sm:px-6 lg:px-8 pt-[70px] lg:pt-6 no-print">
                    <div class="max-w-6xl mx-auto">
                        <div class="bg-brand-50 border border-brand-200 text-brand-800 px-5 py-4 rounded-2xl font-medium text-sm flex items-center gap-3 slide-down shadow-sm">
                            <span class="w-8 h-8 bg-brand-100 rounded-full flex items-center justify-center text-brand-600 flex-shrink-0"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg></span>
                            {{ session('success') }}
                        </div>
                    </div>
                </div>
            @endif
            @if(session('error'))
                <div class="px-4 sm:px-6 lg:px-8 pt-[70px] lg:pt-6 no-print">
                    <div class="max-w-6xl mx-auto">
                        <div class="bg-red-50 border border-red-200 text-red-800 px-5 py-4 rounded-2xl font-medium text-sm flex items-center gap-3 slide-down shadow-sm">
                            <span class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center text-red-600 flex-shrink-0"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg></span>
                            {{ session('error') }}
                        </div>
                    </div>
                </div>
            @endif
            {{-- Incomplete Profile Warning --}}
            @if(auth()->user()->isVoter() && (!auth()->user()->student_id || !auth()->user()->program_id))
                <div class="px-4 sm:px-6 lg:px-8 {{ session('success') || session('error') ? 'pt-2' : 'pt-[70px] lg:pt-6' }} no-print">
                    <div class="max-w-6xl mx-auto">
                        <div class="bg-amber-50 border border-amber-200 text-amber-800 px-5 py-4 rounded-2xl font-medium text-sm flex items-center gap-3 slide-down shadow-sm">
                            <span class="w-8 h-8 bg-amber-100 rounded-full flex items-center justify-center text-amber-600 flex-shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            </span>
                            <div class="flex-1">
                                <span class="font-bold">Complete your profile to vote!</span>
                                <span class="text-amber-700">Please add your <strong>Student ID</strong> and <strong>Program/Course</strong> before casting your vote.</span>
                            </div>
                            <a href="{{ route('profile.show') }}" class="flex-shrink-0 bg-amber-600 text-white px-4 py-2 rounded-xl text-xs font-bold hover:bg-amber-700 transition">
                                Complete Profile →
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Page content --}}
            <main class="flex-1 px-4 sm:px-6 lg:px-8 {{ session('success') || session('error') ? 'py-4' : 'pt-[70px] lg:pt-6 pb-6' }} sm:pb-8">
                <div class="max-w-6xl mx-auto">
                    @yield('content')
                </div>
            </main>

            {{-- Footer --}}
            <footer class="bg-dark-900/60 backdrop-blur-sm text-white text-center py-5 mt-auto no-print border-t border-white/10">
                <p class="text-xs font-bold tracking-wide">AGUSAN DEL SUR STATE UNIVERSITY</p>
                <p class="text-white/40 text-[10px] mt-1">Online Voting System &copy; {{ date('Y') }}</p>
            </footer>
        </div>
    </div>

    @yield('scripts')

    {{-- ═══ PAGE LOADER SCRIPT ═══ --}}
    <script>
    (function() {
        var loader = document.getElementById('page-loader');
        var navProgress = document.getElementById('nav-progress');

        // ── Hide loader once page is fully loaded ──
        function hideLoader() {
            if (loader) {
                loader.classList.add('loader-hidden');
                setTimeout(function() {
                    loader.style.display = 'none';
                }, 450);
            }
        }

        // Hide on window load
        if (document.readyState === 'complete') {
            hideLoader();
        } else {
            window.addEventListener('load', hideLoader);
        }

        // Fallback: hide after 4s max in case load event is slow
        setTimeout(hideLoader, 4000);

        // ── Show slim progress bar on internal link navigation ──
        var progressWidth = 0;
        var progressInterval = null;

        function startNavProgress() {
            if (!navProgress) return;
            progressWidth = 0;
            navProgress.style.display = 'block';
            navProgress.style.width = '0%';
            navProgress.style.opacity = '1';

            progressInterval = setInterval(function() {
                if (progressWidth < 30) {
                    progressWidth += 3;
                } else if (progressWidth < 60) {
                    progressWidth += 2;
                } else if (progressWidth < 85) {
                    progressWidth += 0.5;
                } else if (progressWidth < 95) {
                    progressWidth += 0.1;
                }
                navProgress.style.width = progressWidth + '%';
            }, 50);
        }

        function completeNavProgress() {
            if (!navProgress) return;
            clearInterval(progressInterval);
            navProgress.style.width = '100%';
            setTimeout(function() {
                navProgress.style.opacity = '0';
                setTimeout(function() {
                    navProgress.style.display = 'none';
                    navProgress.style.width = '0%';
                }, 300);
            }, 200);
        }

        // Intercept clicks on internal links (not forms, not new tabs)
        document.addEventListener('click', function(e) {
            var link = e.target.closest('a');
            if (!link) return;

            // Skip external links, anchor links, javascript:, mailto:, etc.
            var href = link.getAttribute('href');
            if (!href) return;
            if (href.startsWith('#') || href.startsWith('javascript:') || href.startsWith('mailto:') || href.startsWith('tel:')) return;
            if (link.target === '_blank' || link.hasAttribute('download')) return;
            if (e.ctrlKey || e.metaKey || e.shiftKey) return;

            // It's an internal navigation — show progress
            startNavProgress();
        });

        // Also show on form submissions
        document.addEventListener('submit', function(e) {
            startNavProgress();
        });

        // Complete progress when leaving or when page shows from cache
        window.addEventListener('beforeunload', function() {
            completeNavProgress();
        });

        // Handle back/forward cache (bfcache)
        window.addEventListener('pageshow', function(e) {
            if (e.persisted) {
                hideLoader();
                completeNavProgress();
            }
        });
    })();
    </script>
</body>
</html>
