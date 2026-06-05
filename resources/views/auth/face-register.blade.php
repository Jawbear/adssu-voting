<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Face Registration - ADSSU Online Voting System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
    <script>
        tailwind.config = {
            theme: { extend: { fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] }, colors: { brand: { 50: '#ECFDF5', 100: '#D1FAE5', 200: '#A7F3D0', 400: '#34D399', 500: '#10B981', 600: '#059669', 700: '#047857', 800: '#065F46', 900: '#064E3B' }, gold: { 400: '#FBBF24', 500: '#F59E0B', 600: '#D97706' } } } }
        }
    </script>
    <style>
        * { font-family: 'Inter', system-ui, sans-serif; }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(24px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes scan { 0%, 100% { top: 10%; } 50% { top: 60%; } }
        @keyframes check-in { 0% { transform: scale(0) rotate(-45deg); opacity: 0; } 100% { transform: scale(1) rotate(0); opacity: 1; } }
        @keyframes breathe { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.015); } }
        @keyframes shrink { from { width: 100%; } to { width: 0%; } }
        .fade-up { animation: fadeUp 0.6s ease-out both; }
        #video, #preview { transform: scaleX(-1); }
        #canvas { display: none; }
        .face-guide { border-radius: 50%; aspect-ratio: 1; width: 65%; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); }
        .face-guide-inner { border: 1px solid rgba(255,255,255,0.15); border-radius: 50%; width: 72%; height: 72%; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); }
        .scan-line { position: absolute; left: 10%; right: 10%; height: 2px; background: linear-gradient(90deg, transparent, rgba(16,185,129,0.7), transparent); animation: scan 2.5s ease-in-out infinite; box-shadow: 0 0 12px rgba(16,185,129,0.3); }
        .face-guide-dot { position: absolute; width: 18px; height: 18px; }
        .face-guide-dot.tl { top: -1px; left: -1px; border-top: 3px solid; border-left: 3px solid; border-radius: 4px 0 0 0; }
        .face-guide-dot.tr { top: -1px; right: -1px; border-top: 3px solid; border-right: 3px solid; border-radius: 0 4px 0 0; }
        .face-guide-dot.bl { bottom: -1px; left: -1px; border-bottom: 3px solid; border-left: 3px solid; border-radius: 0 0 0 4px; }
        .face-guide-dot.br { bottom: -1px; right: -1px; border-bottom: 3px solid; border-right: 3px solid; border-radius: 0 0 4px 0; }
        .checkmark { animation: check-in 0.4s ease-out forwards; }
        .progress-bar { height: 3px; background: rgba(16,185,129,0.3); border-radius: 2px; overflow: hidden; position: absolute; bottom: 0; left: 0; right: 0; }
        .progress-fill { height: 100%; background: linear-gradient(90deg, #10B981, #34D399); border-radius: 2px; animation: shrink 1.2s linear forwards; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-brand-900 via-brand-800 to-brand-900 flex items-center justify-center p-4 relative overflow-hidden antialiased">
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,rgba(16,185,129,0.12)_0%,transparent_60%),radial-gradient(ellipse_at_bottom_left,rgba(251,191,36,0.06)_0%,transparent_60%)]"></div>

    <div x-data="faceCapture()" class="relative z-10 w-full max-w-lg md:max-w-xl lg:max-w-2xl fade-up px-2 sm:px-0">
        <div class="bg-white/95 backdrop-blur-2xl rounded-2xl sm:rounded-3xl shadow-2xl overflow-hidden border border-white/50">

            <div class="bg-gradient-to-br from-brand-700 via-brand-600 to-brand-800 px-4 sm:px-6 py-4 sm:py-5 text-center relative">
                <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMjAiIGN5PSIyMCIgcj0iMSIgZmlsbD0icmdiYSgyNTUsMjU1LDI1NSwwLjA0KSIvPjwvc3ZnPg==')]"></div>
                <div class="relative">
                    <div class="w-16 h-16 mx-auto mb-2.5 bg-white/10 rounded-full backdrop-blur border-2 border-gold-400/40 flex items-center justify-center">
                        <svg class="w-8 h-8 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <h2 class="text-gold-400 font-extrabold text-sm tracking-[0.15em] uppercase">ADSSU</h2>
                    <h1 class="text-white font-bold text-lg mt-0.5">Face Registration</h1>
                </div>
            </div>

            <div class="px-4 sm:px-6 py-4 sm:py-6">
                <div class="flex items-center justify-center gap-1.5 sm:gap-2 mb-4 sm:mb-6">
                    <div class="flex items-center gap-1 sm:gap-1.5">
                        <span class="w-6 h-6 sm:w-7 sm:h-7 bg-brand-500 text-white rounded-full flex items-center justify-center text-[10px] sm:text-xs font-bold">1</span>
                        <span class="text-gray-600 text-[10px] sm:text-xs font-semibold sm:inline">Email Verified</span>
                    </div>
                    <div class="w-6 sm:w-10 h-px bg-gradient-to-r from-brand-400 to-gray-300"></div>
                    <div class="flex items-center gap-1 sm:gap-1.5">
                        <span class="w-6 h-6 sm:w-7 sm:h-7 bg-brand-500 text-white rounded-full flex items-center justify-center text-[10px] sm:text-xs font-bold">2</span>
                        <span class="text-brand-700 text-[10px] sm:text-xs font-bold">Face Capture</span>
                    </div>
                </div>

                <div class="bg-amber-50 border border-amber-200 rounded-xl px-3 sm:px-4 py-2.5 sm:py-3 mb-4 sm:mb-5">
                    <div class="flex items-start gap-2 sm:gap-3">
                        <div class="w-5 h-5 sm:w-6 sm:h-6 bg-amber-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                            <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-amber-800 text-[10px] sm:text-xs font-bold mb-1">How to position your face:</p>
                            <ol class="text-amber-700 text-[10px] sm:text-xs space-y-0.5 sm:space-y-1 list-decimal list-inside">
                                <li class="truncate sm:truncate-none">Face the camera directly</li>
                                <li class="truncate sm:truncate-none">Keep your face inside the oval guide</li>
                                <li class="truncate sm:truncate-none">Ensure <strong>good lighting</strong> (no backlight)</li>
                                <li class="hidden sm:list-item">Remove glasses or mask if possible</li>
                                <li>Stay still — it will capture <strong>automatically</strong></li>
                            </ol>
                        </div>
                    </div>
                </div>

                @if(session('success'))
                    <div class="bg-brand-50 text-brand-700 rounded-xl px-4 py-3 mb-4 text-sm font-semibold flex items-center gap-2.5 border border-brand-100">
                        <div class="w-6 h-6 bg-brand-100 rounded-full flex items-center justify-center flex-shrink-0"><svg class="w-3.5 h-3.5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg></div>
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('info'))
                    <div class="bg-blue-50 text-blue-700 rounded-xl px-4 py-3 mb-4 text-sm font-semibold flex items-center gap-2.5 border border-blue-100">
                        <div class="w-6 h-6 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">i</div>
                        {{ session('info') }}
                    </div>
                @endif

                <div id="error-msg" class="bg-red-50 text-red-700 rounded-xl px-4 py-3 mb-4 text-sm font-semibold flex items-center gap-2.5 border border-red-100 hidden">
                    <div class="w-6 h-6 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0 text-xs">!</div>
                    <span id="error-text"></span>
                </div>

                <div class="relative bg-gray-900 rounded-xl sm:rounded-2xl overflow-hidden aspect-[3/4] sm:aspect-[4/3] lg:aspect-[4/3] mb-4 sm:mb-5 flex items-center justify-center shadow-xl max-h-[70vh] sm:max-h-none"
                    :class="{
                        'ring-2 sm:ring-3 ring-yellow-400/60': detectState === 'face_detected',
                        'ring-2 sm:ring-3 ring-brand-400/70': detectState === 'face_ready',
                        'ring-2 sm:ring-3 ring-brand-400/70': detectState === 'capturing'
                    }">

                    <video id="video" autoplay playsinline muted
                        class="w-full h-full object-cover"
                        :class="{ 'hidden': !streamActive || captured }"></video>

                    <div x-show="streamActive && !captured" class="absolute inset-0 pointer-events-none">
                        <div class="face-guide"
                            :style="detectState === 'face_detected' ? 'border-color: rgba(251,191,36,0.7); border-style: solid;' : (detectState === 'face_ready' || detectState === 'capturing' ? 'border-color: rgba(16,185,129,0.8); border-style: solid;' : 'border-color: rgba(255,255,255,0.5); border-style: dashed;')"
                            :class="{ 'animate-breathe': detectState === 'face_ready' || detectState === 'capturing' }"
                            style="transition: all 0.3s ease; border-width: 2px;">
                            <div class="face-guide-inner"></div>
                            <div class="face-guide-dot tl"
                                :style="(detectState === 'face_detected') ? 'border-color: rgba(251,191,36,0.9)' : (detectState === 'face_ready' || detectState === 'capturing') ? 'border-color: rgba(16,185,129,0.9)' : 'border-color: rgba(255,255,255,0.7)'"></div>
                            <div class="face-guide-dot tr"
                                :style="(detectState === 'face_detected') ? 'border-color: rgba(251,191,36,0.9)' : (detectState === 'face_ready' || detectState === 'capturing') ? 'border-color: rgba(16,185,129,0.9)' : 'border-color: rgba(255,255,255,0.7)'"></div>
                            <div class="face-guide-dot bl"
                                :style="(detectState === 'face_detected') ? 'border-color: rgba(251,191,36,0.9)' : (detectState === 'face_ready' || detectState === 'capturing') ? 'border-color: rgba(16,185,129,0.9)' : 'border-color: rgba(255,255,255,0.7)'"></div>
                            <div class="face-guide-dot br"
                                :style="(detectState === 'face_detected') ? 'border-color: rgba(251,191,36,0.9)' : (detectState === 'face_ready' || detectState === 'capturing') ? 'border-color: rgba(16,185,129,0.9)' : 'border-color: rgba(255,255,255,0.7)'"></div>
                        </div>

                        <div class="scan-line" x-show="detectState === 'no_face' || detectState === 'face_detected'"></div>

                        <div x-show="detectState === 'face_ready' || detectState === 'capturing'"
                            class="absolute inset-0 bg-brand-500/5 pointer-events-none"></div>
                    </div>

                    <img id="preview" x-show="captured" x-cloak
                        class="w-full h-full object-cover"
                        :src="imageData">

                    <div x-show="!streamActive && !loadingCamera && !modelsLoading" class="text-center p-8">
                        <div class="w-24 h-24 mx-auto mb-4 bg-gray-800/60 rounded-full flex items-center justify-center border-2 border-dashed border-gray-600">
                            <svg class="w-10 h-10 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                        </div>
                        <p class="text-gray-400 font-semibold text-sm mb-2">Camera Required</p>
                        <p class="text-gray-500 text-xs leading-relaxed max-w-xs mx-auto">Camera access is needed to capture your face for biometric verification.</p>
                    </div>

                    <div x-show="modelsLoading" x-cloak class="text-center p-8">
                        <div class="w-12 h-12 border-3 border-brand-400 border-t-transparent rounded-full animate-spin mx-auto mb-3"></div>
                        <p class="text-gray-400 text-sm font-medium">Loading face recognition model...</p>
                    </div>

                    <div x-show="loadingCamera" x-cloak class="text-center p-8">
                        <div class="w-12 h-12 border-3 border-brand-400 border-t-transparent rounded-full animate-spin mx-auto mb-3"></div>
                        <p class="text-gray-400 text-sm font-medium">Accessing camera...</p>
                    </div>

                    <div x-show="captured" x-cloak class="absolute top-3 right-3 w-10 h-10 bg-brand-500 rounded-full flex items-center justify-center shadow-lg z-10">
                        <svg class="w-5 h-5 text-white checkmark" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                    </div>

                    <div x-show="streamActive && !captured" class="absolute bottom-3 left-3 right-3 flex justify-center z-10">
                        <div class="px-4 py-2 rounded-full text-xs font-bold shadow-lg backdrop-blur-md transition-all duration-300"
                            :class="{
                                'bg-black/60 text-white': detectState === 'no_face',
                                'bg-yellow-500/80 text-white': detectState === 'face_detected',
                                'bg-brand-500/80 text-white': detectState === 'face_ready',
                                'bg-brand-500 text-white': detectState === 'capturing'
                            }">
                            <span x-show="detectState === 'no_face'">Position your face in the oval guide</span>
                            <span x-show="detectState === 'face_detected'">Move face to center of guide</span>
                            <span x-show="detectState === 'face_ready'" class="flex items-center gap-1.5">
                                <span>Hold still</span>
                                <span class="flex gap-0.5">
                                    <span class="w-1.5 h-1.5 bg-white rounded-full animate-bounce" style="animation-delay:0s"></span>
                                    <span class="w-1.5 h-1.5 bg-white rounded-full animate-bounce" style="animation-delay:0.15s"></span>
                                    <span class="w-1.5 h-1.5 bg-white rounded-full animate-bounce" style="animation-delay:0.3s"></span>
                                </span>
                            </span>
                            <span x-show="detectState === 'capturing'" class="flex items-center gap-1.5">
                                <span class="w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                                Capturing...
                            </span>
                            <span x-show="detectState === 'no_face'" class="ml-1 opacity-70">(or tap button to capture)</span>
                        </div>
                    </div>
                </div>

                <canvas id="canvas"></canvas>

                <div class="space-y-2.5 sm:space-y-3">
                    <button x-show="!streamActive && !loadingCamera && !modelsLoading" @click="startCamera()" :disabled="!faceApiReady"
                        class="w-full bg-gradient-to-r from-brand-600 to-brand-700 text-white rounded-xl sm:rounded-2xl py-3 sm:py-3.5 font-bold text-xs sm:text-sm hover:from-brand-700 hover:to-brand-800 transition-all shadow-lg shadow-brand-600/25 hover:shadow-brand-600/40 hover:-translate-y-0.5 active:translate-y-0 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:translate-y-0 disabled:shadow-none flex items-center justify-center gap-2 sm:gap-2.5">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Allow Camera & Start
                    </button>

                    <button x-show="streamActive && !captured" @click="manualCapture()" :disabled="processing"
                        class="w-full bg-gradient-to-r from-brand-600 to-brand-700 text-white rounded-xl sm:rounded-2xl py-3 sm:py-3.5 font-bold text-xs sm:text-sm hover:from-brand-700 hover:to-brand-800 transition-all shadow-lg shadow-brand-600/25 hover:shadow-brand-600/40 hover:-translate-y-0.5 active:translate-y-0 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:translate-y-0 disabled:shadow-none flex items-center justify-center gap-2 sm:gap-2.5">
                        <svg x-show="!processing" class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span x-show="!processing">Manual Capture</span>
                        <span x-show="processing" x-cloak class="flex items-center gap-1.5 sm:gap-2">
                            <span class="w-3 h-3 sm:w-4 sm:h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                            Processing...
                        </span>
                    </button>

                    <div x-show="streamActive && captured && !descriptorReady" x-cloak class="flex gap-2 sm:gap-3">
                        <button @click="retake()"
                            class="flex-1 bg-white border-2 border-gray-200 text-gray-700 rounded-xl sm:rounded-2xl py-3 sm:py-3.5 font-bold text-xs sm:text-sm hover:bg-gray-50 hover:border-gray-300 hover:shadow-md transition-all hover:-translate-y-0.5 active:translate-y-0 flex items-center justify-center gap-1.5 sm:gap-2">
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            Retake
                        </button>
                        <div x-show="processing"
                            class="flex-1 bg-white border-2 border-brand-200 text-brand-700 rounded-xl sm:rounded-2xl py-3 sm:py-3.5 font-bold text-xs sm:text-sm flex items-center justify-center gap-1.5 sm:gap-2">
                            <span class="w-3.5 h-3.5 border-2 border-brand-400 border-t-transparent rounded-full animate-spin"></span>
                            Analyzing face...
                        </div>
                    </div>
                    <div x-show="streamActive && captured && descriptorReady" x-cloak class="flex gap-2 sm:gap-3">
                        <button @click="retake()"
                            class="flex-1 bg-white border-2 border-gray-200 text-gray-700 rounded-xl sm:rounded-2xl py-3 sm:py-3.5 font-bold text-xs sm:text-sm hover:bg-gray-50 hover:border-gray-300 hover:shadow-md transition-all hover:-translate-y-0.5 active:translate-y-0 flex items-center justify-center gap-1.5 sm:gap-2">
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            Retake
                        </button>
                        <button @click="submitFace()" :disabled="submitting"
                            class="flex-1 bg-gradient-to-r from-brand-600 to-brand-700 text-white rounded-xl sm:rounded-2xl py-3 sm:py-3.5 font-bold text-xs sm:text-sm hover:from-brand-700 hover:to-brand-800 transition-all shadow-lg shadow-brand-600/25 hover:shadow-brand-600/40 hover:-translate-y-0.5 active:translate-y-0 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:translate-y-0 disabled:shadow-none flex items-center justify-center gap-1.5 sm:gap-2">
                            <svg x-show="!submitting" class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span x-show="!submitting">Save & Continue</span>
                            <span x-show="submitting" x-cloak class="flex items-center gap-1.5 sm:gap-2">
                                <span class="w-3 h-3 sm:w-4 sm:h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                                Saving...
                            </span>
                        </button>
                    </div>
                </div>

                <div class="mt-4 sm:mt-6 pt-3 sm:pt-4 border-t border-gray-100">
                    <p class="text-gray-400 text-[10px] sm:text-xs text-center">Your face data is encrypted and stored securely.</p>
                </div>
            </div>
        </div>

        <p class="text-center text-brand-400/50 text-xs mt-5 font-medium">
            &copy; {{ date('Y') }} Agusan Del Sur State University
        </p>
    </div>

    <script>
        function faceCapture() {
            return {
                stream: null,
                streamActive: false,
                loadingCamera: false,
                captured: false,
                processing: false,
                submitting: false,
                imageData: null,
                detectState: 'no_face',
                hasFaceDetector: true,
                detectLoop: null,
                holdTimer: null,
                stableFrames: 0,
                faceApiReady: false,
                modelsLoading: true,
                faceDescriptor: null,
                descriptorReady: false,

                async init() {
                    this.modelsLoading = true;
                    try {
                        const url = '/face-models';
                        await faceapi.nets.tinyFaceDetector.loadFromUri(url);
                        await faceapi.nets.faceLandmark68Net.loadFromUri(url);
                        await faceapi.nets.faceRecognitionNet.loadFromUri(url);
                        this.faceApiReady = true;
                    } catch (e) {
                        console.error('Face-API model loading failed:', e);
                        this.showError('Face recognition model failed to load. Please refresh the page.');
                    }
                    this.modelsLoading = false;
                },

                async startCamera() {
                    this.loadingCamera = true;
                    this.hideError();
                    try {
                        this.stream = await navigator.mediaDevices.getUserMedia({
                            video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 480 } },
                            audio: false
                        });
                        const video = document.getElementById('video');
                        video.srcObject = this.stream;
                        await video.play();

                        this.streamActive = true;
                        this.loadingCamera = false;

                        this.initFaceDetection();
                    } catch (e) {
                        this.loadingCamera = false;
                        if (e.name === 'NotAllowedError' || e.name === 'PermissionDeniedError') {
                            this.showError('Camera access was denied. Please allow camera permission in your browser settings, then refresh the page.');
                        } else if (e.name === 'NotFoundError') {
                            this.showError('No camera found on this device.');
                        } else {
                            this.showError('Unable to access camera: ' + e.message);
                        }
                    }
                },

                initFaceDetection() {
                    this.hasFaceDetector = true;
                    this.startDetectionLoop();
                },

                startDetectionLoop() {
                    const video = document.getElementById('video');
                    const detect = async () => {
                        if (!this.streamActive || this.captured) return;

                        try {
                            const result = await faceapi.detectSingleFace(video, { scoreThreshold: 0.3 });

                            if (result) {
                                const box = result.detection.box;
                                const vw = video.videoWidth || 640;
                                const vh = video.videoHeight || 480;

                                const faceCx = box.x + box.width / 2;
                                const faceCy = box.y + box.height / 2;
                                const centerX = vw / 2;
                                const centerY = vh / 2;

                                const guideRadiusX = vw * 0.325;
                                const guideRadiusY = vh * 0.325;

                                const faceRadius = Math.max(box.width, box.height) / 2;
                                const isCentered =
                                    Math.abs(faceCx - centerX) + faceRadius < guideRadiusX &&
                                    Math.abs(faceCy - centerY) + faceRadius < guideRadiusY;

                                const isSizedRight = faceRadius > guideRadiusY * 0.35 && faceRadius < guideRadiusY * 0.8;

                                if (isCentered && isSizedRight) {
                                    if (this.detectState !== 'face_ready' && this.detectState !== 'capturing') {
                                        this.detectState = 'face_ready';
                                        this.stableFrames = 0;
                                    }

                                    this.stableFrames++;

                                    if (this.stableFrames >= 5 && this.detectState === 'face_ready') {
                                        this.detectState = 'capturing';
                                        setTimeout(() => this.autoCapture(), 300);
                                    }
                                } else {
                                    this.detectState = 'face_detected';
                                    this.stableFrames = 0;
                                }
                            } else {
                                this.detectState = 'no_face';
                                this.stableFrames = 0;
                            }
                        } catch (e) {
                            if (this.detectState !== 'no_face') {
                                this.detectState = 'no_face';
                                this.stableFrames = 0;
                            }
                        }

                        if (this.streamActive && !this.captured) {
                            this.detectLoop = setTimeout(detect, 150);
                        }
                    };

                    this.detectLoop = setTimeout(detect, 150);
                },

                autoCapture() {
                    if (this.captured) return;
                    this.capture();
                },

                async capture() {
                    const video = document.getElementById('video');
                    const canvas = document.getElementById('canvas');
                    canvas.width = video.videoWidth || 640;
                    canvas.height = video.videoHeight || 480;
                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
                    this.imageData = canvas.toDataURL('image/jpeg', 0.85);

                    this.captured = true;

                    if (this.detectLoop) {
                        cancelAnimationFrame(this.detectLoop);
                        this.detectLoop = null;
                    }

                    this.stopStream();

                    if (this.faceApiReady) {
                        await this.extractDescriptor();
                    }
                },

                async extractDescriptor() {
                    this.processing = true;
                    try {
                        const canvas = document.getElementById('canvas');
                        const result = await faceapi.detectSingleFace(canvas, { scoreThreshold: 0.3 })
                            .withFaceLandmarks()
                            .withFaceDescriptor();

                        if (result && result.descriptor && result.descriptor.length > 0) {
                            this.faceDescriptor = Array.from(result.descriptor);
                            this.descriptorReady = true;
                        } else {
                            this.showError('No face detected in the captured image. Please retake with better lighting.');
                            this.descriptorReady = false;
                        }
                    } catch (e) {
                        console.error('Descriptor extraction failed:', e);
                        this.showError('Face analysis failed. Please retake with better lighting.');
                        this.descriptorReady = false;
                    }
                    this.processing = false;
                },

                manualCapture() {
                    if (this.processing) return;
                    this.processing = true;
                    setTimeout(async () => {
                        await this.capture();
                        this.processing = false;
                    }, 300);
                },

                stopStream() {
                    if (this.stream) {
                        this.stream.getTracks().forEach(t => t.stop());
                        this.stream = null;
                    }
                },

                retake() {
                    this.captured = false;
                    this.imageData = null;
                    this.detectState = 'no_face';
                    this.stableFrames = 0;
                    this.faceDescriptor = null;
                    this.descriptorReady = false;
                    this.hideError();
                    this.startCamera();
                },

                async submitFace() {
                    if (!this.faceDescriptor || !this.descriptorReady || this.submitting) {
                        if (!this.faceDescriptor) {
                            this.showError('No face data captured. Please retake.');
                        }
                        return;
                    }

                    this.submitting = true;
                    this.hideError();

                    try {
                        const response = await fetch('{{ route('register.face.store') }}', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                            body: JSON.stringify({ descriptor: JSON.stringify(this.faceDescriptor) })
                        });

                        const data = await response.json();
                        if (data.success) {
                            window.location.href = data.redirect;
                        } else {
                            this.showError(data.message || 'Face registration failed. Please try again.');
                            this.submitting = false;
                        }
                    } catch (e) {
                        this.showError('Network error. Please check your connection and try again.');
                        this.submitting = false;
                    }
                },

                showError(msg) {
                    const el = document.getElementById('error-msg');
                    const text = document.getElementById('error-text');
                    text.textContent = msg;
                    el.classList.remove('hidden');
                },

                hideError() {
                    document.getElementById('error-msg').classList.add('hidden');
                }
            }
        }
    </script>
</body>
</html>
