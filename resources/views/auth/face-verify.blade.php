<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Face Verification - ADSSU Online Voting System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@vladmandic/face-api@1/dist/face-api.js"></script>
    <script>
        tailwind.config = {
            theme: { extend: { fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] }, colors: { brand: { 50: '#ECFDF5', 100: '#D1FAE5', 200: '#A7F3D0', 400: '#34D399', 500: '#10B981', 600: '#059669', 700: '#047857', 800: '#065F46', 900: '#064E3B' }, gold: { 400: '#FBBF24', 500: '#F59E0B', 600: '#D97706' } } } }
        }
    </script>
    <style>
        * { font-family: 'Inter', system-ui, sans-serif; }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(24px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes pulse-ring { 0% { transform: scale(1); opacity: 0.6; } 50% { transform: scale(1.03); opacity: 0.3; } 100% { transform: scale(1); opacity: 0.6; } }
        @keyframes scan-line { 0% { top: 0; } 50% { top: 100%; } 100% { top: 0; } }
        @keyframes check-in { 0% { transform: scale(0) rotate(-45deg); opacity: 0; } 100% { transform: scale(1) rotate(0); opacity: 1; } }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes matched-pulse { 0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.6); } 70% { box-shadow: 0 0 0 30px rgba(16, 185, 129, 0); } 100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); } }
        .fade-up { animation: fadeUp 0.6s ease-out both; }
        #video { transform: scaleX(-1); }
        #canvas { display: none; }
        .scan-ring { animation: pulse-ring 1.5s ease-in-out infinite; }
        .scan-line { animation: scan-line 2s ease-in-out infinite; }
        .checkmark { animation: check-in 0.4s ease-out forwards; }
        .fade-in { animation: fadeIn 0.3s ease-out both; }
        .matched-glow { animation: matched-pulse 0.8s ease-out; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-3 relative overflow-hidden antialiased">
    <div class="fixed inset-0 z-0">
        <img src="/images/background.webp" alt="" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-brand-900/60 backdrop-blur-[2px]"></div>
    </div>

    <div x-data="faceVerify()" class="relative z-10 w-full max-w-lg md:max-w-lg lg:max-w-xl fade-up px-2 sm:px-0">
        <div class="bg-white/95 backdrop-blur-2xl rounded-2xl sm:rounded-3xl shadow-2xl overflow-hidden border border-white/50">

            <div class="bg-gradient-to-br from-brand-700 via-brand-600 to-brand-800 px-4 py-3 sm:py-4 text-center relative">
                <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMjAiIGN5PSIyMCIgcj0iMSIgZmlsbD0icmdiYSgyNTUsMjU1LDI1NSwwLjA0KSIvPjwvc3ZnPg==')]"></div>
                <div class="relative">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 mx-auto mb-1.5 bg-white/10 rounded-full backdrop-blur border-2 border-gold-400/40 flex items-center justify-center">
                        <svg class="w-6 h-6 sm:w-7 sm:h-7 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <h2 class="text-gold-400 font-extrabold text-[10px] sm:text-xs tracking-[0.15em] uppercase">ADSSU</h2>
                    <h1 class="text-white font-bold text-sm sm:text-base mt-0.5">Face Verification</h1>
                </div>
            </div>

            <div class="px-3 sm:px-4 py-3 sm:py-4">
                <div class="flex items-center justify-center gap-1.5 mb-3">
                    <div class="flex items-center gap-1">
                        <span class="w-5 h-5 sm:w-6 sm:h-6 bg-brand-500 text-white rounded-full flex items-center justify-center text-[9px] sm:text-[10px] font-bold">✓</span>
                        <span class="text-gray-600 text-[9px] sm:text-[10px] font-semibold">Password</span>
                    </div>
                    <div class="w-5 sm:w-8 h-px bg-gradient-to-r from-brand-400 to-gray-300"></div>
                    <div class="flex items-center gap-1">
                        <span class="w-5 h-5 sm:w-6 sm:h-6 bg-brand-500 text-white rounded-full flex items-center justify-center text-[9px] sm:text-[10px] font-bold">2</span>
                        <span class="text-brand-700 text-[9px] sm:text-[10px] font-bold">Face Scan</span>
                    </div>
                </div>

                <div id="error-msg" class="bg-red-50 text-red-700 rounded-lg px-3 py-2 mb-3 text-xs font-semibold flex items-center gap-2 border border-red-100 hidden">
                    <div class="w-6 h-6 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0 text-xs">!</div>
                    <span id="error-text"></span>
                </div>

                <div class="relative bg-gray-900 rounded-lg sm:rounded-xl overflow-hidden aspect-[3/4] sm:aspect-[4/3] lg:aspect-[16/9] mb-3 flex items-center justify-center shadow-xl max-h-[65vh] sm:max-h-[55vh]">

                    <video id="video" autoplay playsinline muted
                        class="w-full h-full object-cover"
                        :class="{ 'opacity-30': !streamActive || scanningTimeout }"></video>

                    <div x-show="!streamActive && !loadingCamera && !matched && !modelsLoaded" class="text-center p-8">
                        <div class="w-12 h-12 border-3 border-brand-400 border-t-transparent rounded-full animate-spin mx-auto mb-3"></div>
                        <p class="text-gray-400 text-sm font-medium">Loading face detection...</p>
                        <div class="mt-3 mx-auto max-w-[180px] bg-gray-700 rounded-full h-1.5 overflow-hidden">
                            <div class="h-full bg-brand-400 rounded-full transition-all duration-500" :style="'width: ' + (loadProgress === 1 ? '25%' : '100%')"></div>
                        </div>
                    </div>

                    <div x-show="!streamActive && !loadingCamera && !matched && modelsLoaded" class="text-center p-8">
                        <div class="w-24 h-24 mx-auto mb-4 bg-gray-800/60 rounded-full flex items-center justify-center border-2 border-dashed border-gray-600">
                            <svg class="w-10 h-10 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                        </div>
                        <p class="text-gray-400 font-semibold text-sm mb-2">Camera Required</p>
                        <p class="text-gray-500 text-xs leading-relaxed max-w-xs mx-auto">Camera access is needed to verify your identity.</p>
                    </div>

                    <div x-show="loadingCamera" x-cloak class="text-center p-8">
                        <div class="w-12 h-12 border-3 border-brand-400 border-t-transparent rounded-full animate-spin mx-auto mb-3"></div>
                        <p class="text-gray-400 text-sm font-medium">Accessing camera...</p>
                    </div>

                    <div x-show="scanning && !scanningTimeout && !matched" x-cloak
                        class="absolute inset-0 border-[3px] sm:border-4 border-brand-400/60 rounded-xl sm:rounded-2xl scan-ring pointer-events-none z-10">
                        <div class="absolute left-0 right-0 h-0.5 bg-gradient-to-r from-transparent via-brand-400 to-transparent scan-line"></div>
                    </div>

                    <div x-show="scanning && !scanningTimeout && !matched" x-cloak
                        class="absolute bottom-3 sm:bottom-4 left-1/2 -translate-x-1/2 z-20 fade-in">
                        <div class="bg-brand-900/80 backdrop-blur-md rounded-full px-3 sm:px-4 py-1.5 sm:py-2 flex items-center gap-2 sm:gap-2.5 border border-brand-400/30">
                            <span class="w-2 h-2 sm:w-2.5 sm:h-2.5 bg-brand-400 rounded-full animate-pulse"></span>
                            <span class="text-brand-200 text-[10px] sm:text-xs font-semibold">Scanning face...</span>
                        </div>
                    </div>

                    <div x-show="matched" x-cloak
                        class="absolute inset-0 bg-brand-600/30 flex items-center justify-center z-20 matched-glow rounded-xl sm:rounded-2xl">
                        <div class="text-center fade-in">
                            <div class="w-16 h-16 sm:w-20 sm:h-20 mx-auto mb-3 bg-brand-500 rounded-full flex items-center justify-center shadow-lg shadow-brand-500/40">
                                <svg class="w-8 h-8 sm:w-10 sm:h-10 text-white checkmark" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <p class="text-white font-bold text-sm sm:text-base">Face Matched!</p>
                            <p class="text-white/70 text-[10px] sm:text-xs mt-1">Redirecting to dashboard...</p>
                        </div>
                    </div>

                    <div x-show="scanningTimeout" x-cloak
                        class="absolute inset-0 bg-gray-900/80 flex items-center justify-center z-20 rounded-xl sm:rounded-2xl">
                        <div class="text-center p-6 fade-in">
                            <div class="w-16 h-16 mx-auto mb-3 bg-red-500/20 rounded-full flex items-center justify-center border-2 border-red-400/40">
                                <svg class="w-8 h-8 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                            </div>
                            <p class="text-white font-bold text-sm sm:text-base mb-1">Verification Failed</p>
                            <p class="text-gray-400 text-[10px] sm:text-xs leading-relaxed max-w-xs mx-auto">Could not match your face. Try again with better lighting.</p>
                        </div>
                    </div>

                    <div x-show="noFaceDetected" x-cloak
                        class="absolute bottom-14 sm:bottom-16 left-1/2 -translate-x-1/2 z-20 fade-in">
                        <div class="bg-amber-900/80 backdrop-blur-md rounded-full px-3 sm:px-4 py-1.5 sm:py-2 border border-amber-400/30">
                            <span class="text-amber-200 text-[10px] sm:text-xs font-semibold">No face detected — position your face in the frame</span>
                        </div>
                    </div>

                    <div x-show="faceStuck" x-cloak
                         class="absolute inset-0 bg-gray-900/85 flex items-center justify-center z-20 rounded-xl sm:rounded-2xl">
                        <div class="text-center p-6 fade-in">
                            <div class="w-16 h-16 mx-auto mb-3 bg-amber-500/20 rounded-full flex items-center justify-center border-2 border-amber-400/40">
                                <svg class="w-8 h-8 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                            </div>
                            <p class="text-white font-bold text-sm sm:text-base mb-2">Face Scan Taking Too Long</p>
                            <p class="text-gray-400 text-[10px] sm:text-xs leading-relaxed max-w-xs mx-auto mb-4">Make sure your face is well-lit and centered. If the issue persists, contact your election administrator.</p>
                            <button @click="retry()" class="bg-brand-600 hover:bg-brand-700 text-white rounded-lg px-5 py-2 font-bold text-xs transition-all flex items-center gap-2 mx-auto">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                Try Again
                            </button>
                        </div>
                    </div>
                </div>

                <canvas id="canvas"></canvas>

                <div class="space-y-2">
                    <button x-show="!streamActive && !loadingCamera && !matched && modelsLoaded" @click="startCamera()"
                        class="w-full bg-gradient-to-r from-brand-600 to-brand-700 text-white rounded-lg sm:rounded-xl py-2.5 sm:py-3 font-bold text-[10px] sm:text-xs hover:from-brand-700 hover:to-brand-800 transition-all shadow-lg shadow-brand-600/25 hover:shadow-brand-600/40 flex items-center justify-center gap-2">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Allow Camera & Start
                    </button>

                    <button x-show="scanningTimeout" @click="retry()"
                        class="w-full bg-gradient-to-r from-brand-600 to-brand-700 text-white rounded-lg sm:rounded-xl py-2.5 sm:py-3 font-bold text-[10px] sm:text-xs hover:from-brand-700 hover:to-brand-800 transition-all shadow-lg shadow-brand-600/25 hover:shadow-brand-600/40 flex items-center justify-center gap-2">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="right" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        Try Again
                    </button>
                </div>

                <div class="mt-3 pt-2 border-t border-gray-100 text-center">
                    <a href="{{ route('login') }}" class="text-gray-500 text-[9px] sm:text-[10px] font-semibold hover:text-red-600 transition flex items-center justify-center gap-1">
                        <svg class="w-2.5 h-2.5 sm:w-3 sm:h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="right" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                        Cancel & back to login
                    </a>
                </div>
            </div>
        </div>

        <p class="text-center text-white/50 text-[9px] sm:text-[10px] mt-3 font-medium">
            &copy; {{ date('Y') }} Agusan Del Sur State University
        </p>
    </div>

    <script>
        function faceVerify() {
            return {
                stream: null,
                streamActive: false,
                loadingCamera: false,
                modelsLoaded: false,
                landmarksLoaded: false,
                loadProgress: 0,
                scanning: false,
                scanningTimeout: false,
                matched: false,
                noFaceDetected: false,
                scanningInProgress: false,
                consecutiveFails: 0,
                faceStuck: false,
                whiteBgDetected: false,

                init() {
                    this._loadModels();
                },

                async _loadModels() {
                    try {
                        this.loadProgress = 1;
                        const modelPath = 'https://cdn.jsdelivr.net/npm/@vladmandic/face-api@1/model';
                        await faceapi.nets.tinyFaceDetector.loadFromUri(modelPath);
                        try {
                            await faceapi.nets.faceLandmark68TinyNet.loadFromUri(modelPath);
                            this.landmarksLoaded = true;
                        } catch (_) { /* landmarks optional */ }
                        this.loadProgress = 4;
                        this.modelsLoaded = true;

                        setTimeout(() => {
                            try {
                                const w = document.createElement('canvas');
                                w.width = 64; w.height = 64;
                                faceapi.detectSingleFace(w);
                            } catch (_) {}
                        }, 100);
                    } catch (e) {
                        this.showError('Failed to load face models: ' + e.message + '. Please refresh.');
                    }
                },

                async startCamera() {
                    this.loadingCamera = true;
                    this.hideError();
                    this.scanningTimeout = false;
                    this.matched = false;
                    this.consecutiveFails = 0;
                    this.noFaceDetected = false;
                    this.whiteBgDetected = false;
                    this.faceStuck = false;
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
                        this.scanning = true;
                        this.startFastScan();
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

                startFastScan() {
                    const options = new faceapi.TinyFaceDetectorOptions({ inputSize: 320, scoreThreshold: 0.5 });
                    let stableFrames = 0;
                    let scanStart = Date.now();
                    const detect = () => {
                        if (this.matched || this.scanningTimeout || !this.streamActive) return;

                        if (Date.now() - scanStart > 20000) {
                            this.scanningTimeout = true;
                            this.scanning = false;
                            this.faceStuck = true;
                            this.streamActive = false;
                            this.stopStream();
                            return;
                        }

                        const video = document.getElementById('video');
                        const canvas = document.getElementById('canvas');
                        canvas.width = video.videoWidth || 640;
                        canvas.height = video.videoHeight || 480;
                        const ctx = canvas.getContext('2d');
                        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

                        // full-frame corner white detection — printed ID fills whole frame white
                        try {
                            const w = canvas.width, h = canvas.height;
                            const corners = [
                                ctx.getImageData(10, 10, 1, 1).data,
                                ctx.getImageData(w - 11, 10, 1, 1).data,
                                ctx.getImageData(10, h - 11, 1, 1).data,
                                ctx.getImageData(w - 11, h - 11, 1, 1).data,
                            ];
                            if (corners.every(p => p[0] > 235 && p[1] > 235 && p[2] > 235)) {
                                this.scanningTimeout = true;
                                this.scanning = false;
                                this.faceStuck = false;
                                this.streamActive = false;
                                this.stopStream();
                                this.showError('White background detected — printed photos are not allowed. Use your actual face.');
                                return;
                            }
                        } catch (_) {}

                        faceapi.detectSingleFace(canvas, options).then(result => {
                            if (this.matched || this.scanningTimeout || !this.streamActive) return;

                            if (!result) {
                                this.noFaceDetected = true;
                                stableFrames = 0;
                                requestAnimationFrame(detect);
                                return;
                            }

                            this.noFaceDetected = false;
                            stableFrames++;

                            const box = result.detection.box;

                            if (stableFrames >= 5) {
                                // liveness: compare face texture to background texture
                                // printed photo face and paper border both smooth (ratio ~1)
                                // real face has more texture than wall/background (ratio >1.3)
                                try {
                                    const fx = Math.floor(box.x), fy = Math.floor(box.y);
                                    const fw = Math.floor(box.width), fh = Math.floor(box.height);
                                    const bgx = fx, bgy = Math.min(canvas.height - 5, fy + fh + 10);
                                    const bgw = fw, bgh = Math.min(Math.floor(fh * 0.4), canvas.height - bgy - 1);
                                    if (fw > 10 && fh > 10 && bgw > 10 && bgh > 5) {
                                        const fd = ctx.getImageData(fx, fy, fw, fh).data;
                                        const bd = ctx.getImageData(bgx, bgy, bgw, bgh).data;
                                        const computeStd = (d) => {
                                            let s = 0, sq = 0, c = 0;
                                            for (let i = 0; i < d.length; i += 4) {
                                                const g = 0.299 * d[i] + 0.587 * d[i+1] + 0.114 * d[i+2];
                                                s += g; sq += g * g; c++;
                                            }
                                            return Math.sqrt(sq / c - (s / c) ** 2);
                                        };
                                        const faceStd = computeStd(fd);
                                        const bgStd = computeStd(bd);
                                        if (faceStd < 30 && bgStd < 30 && faceStd < bgStd * 1.3) {
                                            this.scanningTimeout = true;
                                            this.scanning = false;
                                            this.streamActive = false;
                                            this.stopStream();
                                            this.showError('Liveness check failed — printed photo detected. Use your actual face.');
                                            return;
                                        }
                                    }
                                } catch (_) {}

                                this.verifyFace(canvas);
                                return;
                            }

                            requestAnimationFrame(detect);
                        }).catch(() => {
                            if (!this.matched && !this.scanningTimeout && this.streamActive) {
                                requestAnimationFrame(detect);
                            }
                        });
                    };
                    requestAnimationFrame(detect);
                },

                async verifyFace(canvas) {
                    try {
                        const imageData = canvas.toDataURL('image/jpeg', 0.85);

                        const response = await fetch('{{ route('login.face.verify') }}', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                            body: JSON.stringify({ image: imageData })
                        });

                        const data = await response.json();
                        if (data.success) {
                            this.matched = true;
                            this.scanning = false;
                            this.streamActive = false;
                            this.stopStream();
                            setTimeout(() => { window.location.href = data.redirect; }, 1000);
                            return;
                        }

                        this.consecutiveFails++;
                        if (this.consecutiveFails >= 5) {
                            this.scanningTimeout = true;
                            this.scanning = false;
                            return;
                        }
                        requestAnimationFrame(() => this.startFastScan());
                    } catch (e) {
                        this.consecutiveFails++;
                        if (this.consecutiveFails >= 5) {
                            this.scanningTimeout = true;
                            this.scanning = false;
                            return;
                        }
                        requestAnimationFrame(() => this.startFastScan());
                    }
                },

                stopStream() {
                    if (this.stream) {
                        this.stream.getTracks().forEach(t => t.stop());
                        this.stream = null;
                    }
                },

                retry() {
                    this.stopStream();
                    this.scanningTimeout = false;
                    this.streamActive = false;
                    this.matched = false;
                    this.consecutiveFails = 0;
                    this.scanning = false;
                    this.scanningInProgress = false;
                    this.noFaceDetected = false;
                    this.whiteBgDetected = false;
                    this.faceStuck = false;
                    this.hideError();
                    setTimeout(() => this.startCamera(), 100);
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

        document.addEventListener('alpine:init', () => {
            Alpine.data('faceVerify', faceVerify);
        });
    </script>
</body>
</html>
