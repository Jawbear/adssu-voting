<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Face Registration - ADSSU Online Voting System</title>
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
        @keyframes check-in { 0% { transform: scale(0) rotate(-45deg); opacity: 0; } 100% { transform: scale(1) rotate(0); opacity: 1; } }
        .fade-up { animation: fadeUp 0.6s ease-out both; }
        #video, #preview { transform: scaleX(-1); }
        #canvas { display: none; }
        .checkmark { animation: check-in 0.4s ease-out forwards; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-brand-900 via-brand-800 to-brand-900 flex items-center justify-center p-4 relative overflow-hidden antialiased">
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,rgba(16,185,129,0.12)_0%,transparent_60%),radial-gradient(ellipse_at_bottom_left,rgba(251,191,36,0.06)_0%,transparent_60%)]"></div>

    <div x-data="faceCapture()" class="relative z-10 w-full max-w-lg md:max-w-lg lg:max-w-xl fade-up px-2 sm:px-0">
        <div class="bg-white/95 backdrop-blur-2xl rounded-2xl sm:rounded-3xl shadow-2xl overflow-hidden border border-white/50">

            <div class="bg-gradient-to-br from-brand-700 via-brand-600 to-brand-800 px-4 py-3 sm:py-4 text-center relative">
                <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMjAiIGN5PSIyMCIgcj0iMSIgZmlsbD0icmdiYSgyNTUsMjU1LDI1NSwwLjA0KSIvPjwvc3ZnPg==')]"></div>
                <div class="relative">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 mx-auto mb-1.5 bg-white/10 rounded-full backdrop-blur border-2 border-gold-400/40 flex items-center justify-center">
                        <svg class="w-6 h-6 sm:w-7 sm:h-7 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <h2 class="text-gold-400 font-extrabold text-[10px] sm:text-xs tracking-[0.15em] uppercase">ADSSU</h2>
                    <h1 class="text-white font-bold text-sm sm:text-base mt-0.5">Face Registration</h1>
                </div>
            </div>

            <div class="px-3 sm:px-4 py-3 sm:py-4">
                <div class="flex items-center justify-center gap-1.5 mb-3">
                    <div class="flex items-center gap-1">
                        <span class="w-5 h-5 sm:w-6 sm:h-6 bg-brand-500 text-white rounded-full flex items-center justify-center text-[9px] sm:text-[10px] font-bold">1</span>
                        <span class="text-gray-600 text-[9px] sm:text-[10px] font-semibold">Email Verified</span>
                    </div>
                    <div class="w-5 sm:w-8 h-px bg-gradient-to-r from-brand-400 to-gray-300"></div>
                    <div class="flex items-center gap-1">
                        <span class="w-5 h-5 sm:w-6 sm:h-6 bg-brand-500 text-white rounded-full flex items-center justify-center text-[9px] sm:text-[10px] font-bold">2</span>
                        <span class="text-brand-700 text-[9px] sm:text-[10px] font-bold">Face Capture</span>
                    </div>
                </div>

                <div class="bg-amber-50 border border-amber-200 rounded-lg px-3 py-2 mb-3">
                    <div class="flex items-start gap-2 sm:gap-3">
                        <div class="w-5 h-5 sm:w-6 sm:h-6 bg-amber-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                            <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-amber-800 text-[9px] sm:text-[10px] font-bold mb-0.5">Photo tips:</p>
                            <p class="text-amber-700 text-[9px] sm:text-[10px] leading-relaxed">Face the camera directly in good lighting, then tap <strong>"Capture Photo"</strong>.</p>
                        </div>
                    </div>
                </div>

                @if(session('success'))
                    <div class="bg-brand-50 text-brand-700 rounded-xl px-4 py-3 mb-4 text-sm font-semibold flex items-center gap-2.5 border border-brand-100">
                        <div class="w-6 h-6 bg-brand-100 rounded-full flex items-center justify-center flex-shrink-0"><svg class="w-3.5 h-3.5 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg></div>
                        {{ session('success') }}
                    </div>
                @endif

                <div id="error-msg" class="bg-red-50 text-red-700 rounded-xl px-4 py-3 mb-4 text-sm font-semibold flex items-center gap-2.5 border border-red-100 hidden">
                    <div class="w-6 h-6 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0 text-xs">!</div>
                    <span id="error-text"></span>
                </div>

                <div class="relative bg-gray-900 rounded-lg sm:rounded-xl overflow-hidden aspect-[3/4] sm:aspect-[4/3] lg:aspect-[16/9] mb-3 flex items-center justify-center shadow-xl max-h-[65vh] sm:max-h-[55vh]">

                    <video id="video" autoplay playsinline muted
                        class="w-full h-full object-cover"
                        :class="{ 'hidden': !streamActive || captured }"></video>

                    <img id="preview" x-show="captured" x-cloak
                        class="w-full h-full object-cover"
                        :src="imageData">

                    <div x-show="!streamActive && !loadingCamera && !modelsLoaded" class="text-center p-8">
                        <div class="w-12 h-12 border-3 border-brand-400 border-t-transparent rounded-full animate-spin mx-auto mb-3"></div>
                        <p class="text-gray-400 text-sm font-medium">Loading face detection...</p>
                        <div class="mt-3 mx-auto max-w-[180px] bg-gray-700 rounded-full h-1.5 overflow-hidden">
                            <div class="h-full bg-brand-400 rounded-full transition-all duration-500" :style="'width: ' + (loadProgress === 1 ? '25%' : '100%')"></div>
                        </div>
                    </div>

                    <div x-show="!streamActive && !loadingCamera && modelsLoaded && !captured" class="text-center p-8">
                        <div class="w-24 h-24 mx-auto mb-4 bg-gray-800/60 rounded-full flex items-center justify-center border-2 border-dashed border-gray-600">
                            <svg class="w-10 h-10 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                        </div>
                        <p class="text-gray-400 font-semibold text-sm mb-2">Camera Required</p>
                        <p class="text-gray-500 text-xs leading-relaxed max-w-xs mx-auto">Camera access is needed to capture your face.</p>
                    </div>

                    <div x-show="loadingCamera" x-cloak class="text-center p-8">
                        <div class="w-12 h-12 border-3 border-brand-400 border-t-transparent rounded-full animate-spin mx-auto mb-3"></div>
                        <p class="text-gray-400 text-sm font-medium">Accessing camera...</p>
                    </div>

                    <div x-show="faceStuck" x-cloak
                        class="absolute inset-0 bg-gray-900/85 flex items-center justify-center z-20 rounded-xl sm:rounded-2xl">
                        <div class="text-center p-6 fade-in">
                            <div class="w-16 h-16 mx-auto mb-3 bg-amber-500/20 rounded-full flex items-center justify-center border-2 border-amber-400/40">
                                <svg class="w-8 h-8 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                            </div>
                            <p class="text-white font-bold text-sm sm:text-base mb-2">Face Scan Taking Too Long</p>
                            <p class="text-gray-400 text-[10px] sm:text-xs leading-relaxed max-w-xs mx-auto mb-4">Make sure your face is well-lit and centered. If the issue persists, contact your election administrator.</p>
                            <button @click="retake()" class="bg-brand-600 hover:bg-brand-700 text-white rounded-lg px-5 py-2 font-bold text-xs transition-all flex items-center gap-2 mx-auto">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                Try Again
                            </button>
                        </div>
                    </div>

                    <div x-show="captured" x-cloak class="absolute top-3 right-3 w-10 h-10 bg-brand-500 rounded-full flex items-center justify-center shadow-lg z-10">
                        <svg class="w-5 h-5 text-white checkmark" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                    </div>
                </div>

                <canvas id="canvas"></canvas>

                <div class="space-y-2">
                    <button x-show="!streamActive && !loadingCamera && modelsLoaded && !captured" @click="startCamera()"
                        class="w-full bg-gradient-to-r from-brand-600 to-brand-700 text-white rounded-lg sm:rounded-xl py-2.5 sm:py-3 font-bold text-[10px] sm:text-xs hover:from-brand-700 hover:to-brand-800 transition-all shadow-lg shadow-brand-600/25 hover:shadow-brand-600/40 flex items-center justify-center gap-2">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Allow Camera & Start
                    </button>

                    <button x-show="streamActive && !captured && captureReady" @click="capturePhoto()" :disabled="processing"
                        class="w-full bg-gradient-to-r from-brand-600 to-brand-700 text-white rounded-lg sm:rounded-xl py-2.5 sm:py-3 font-bold text-[10px] sm:text-xs hover:from-brand-700 hover:to-brand-800 transition-all shadow-lg shadow-brand-600/25 hover:shadow-brand-600/40 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Capture Photo
                    </button>

                    <button x-show="streamActive && !captured && faceDetected && !captureReady" disabled
                        class="w-full bg-amber-500 text-white rounded-lg sm:rounded-xl py-2.5 sm:py-3 font-bold text-[10px] sm:text-xs cursor-not-allowed flex items-center justify-center gap-2">
                        <span class="w-3 h-3 sm:w-4 sm:h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                        Verifying live presence...
                    </button>

                    <button x-show="streamActive && !captured && !faceDetected" disabled
                        class="w-full bg-gray-400 text-white rounded-lg sm:rounded-xl py-2.5 sm:py-3 font-bold text-[10px] sm:text-xs cursor-not-allowed flex items-center justify-center gap-2">
                        <span class="w-3 h-3 sm:w-4 sm:h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                        Scanning for face...
                    </button>

                    <div x-show="streamActive && captured" x-cloak class="flex gap-2">
                        <button @click="retake()"
                            class="flex-1 bg-white border-2 border-gray-200 text-gray-700 rounded-lg sm:rounded-xl py-2.5 sm:py-3 font-bold text-[10px] sm:text-xs hover:bg-gray-50 hover:border-gray-300 transition-all flex items-center justify-center gap-1.5">
                            <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            Retake
                        </button>
                        <button @click="submitFace()" :disabled="submitting"
                            class="flex-1 bg-gradient-to-r from-brand-600 to-brand-700 text-white rounded-lg sm:rounded-xl py-2.5 sm:py-3 font-bold text-[10px] sm:text-xs hover:from-brand-700 hover:to-brand-800 transition-all shadow-lg shadow-brand-600/25 hover:shadow-brand-600/40 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-1.5">
                            <svg x-show="!submitting" class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span x-show="!submitting">Save & Continue</span>
                            <span x-show="submitting" x-cloak class="flex items-center gap-1.5">
                                <span class="w-3 h-3 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                                Saving...
                            </span>
                        </button>
                    </div>
                </div>

                <div class="mt-3 pt-2.5 border-t border-gray-100">
                    <p class="text-gray-400 text-[9px] sm:text-[10px] text-center">Your face data is encrypted and stored securely.</p>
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
                modelsLoaded: false,
                landmarksLoaded: false,
                loadProgress: 0,
                captured: false,
                processing: false,
                submitting: false,
                detecting: false,
                faceDetected: false,
                captureReady: false,
                imageData: null,
                imageDataList: [],
                faceStuck: false,

                init() {
                    // Start loading models immediately — don't await so Alpine.js renders first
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
                        } catch (_) {}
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
                    this.captureReady = false;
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
                        this.startBackgroundDetection();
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

                startBackgroundDetection() {
                    const options = new faceapi.TinyFaceDetectorOptions({ inputSize: 320, scoreThreshold: 0.5 });
                    let stableFrames = 0;
                    let scanStart = Date.now();
                    const detect = () => {
                        if (!this.streamActive || this.captured) return;

                        if (Date.now() - scanStart > 20000) {
                            this.faceStuck = true;
                            this.captureReady = false;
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
                                this.faceStuck = true;
                                this.captureReady = false;
                                this.streamActive = false;
                                this.stopStream();
                                this.showError('White background detected — printed photos are not allowed. Use your actual face.');
                                return;
                            }
                        } catch (_) {}

                        faceapi.detectSingleFace(canvas, options).then(result => {
                            if (!this.streamActive || this.captured) return;

                            if (!result) {
                                this.faceDetected = false;
                                stableFrames = 0;
                                requestAnimationFrame(detect);
                                return;
                            }

                            this.faceDetected = true;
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
                                            this.faceStuck = true;
                                            this.captureReady = false;
                                            this.streamActive = false;
                                            this.stopStream();
                                            this.showError('Liveness check failed — printed photo detected. Use your actual face.');
                                            return;
                                        }
                                    }
                                } catch (_) {}
                                this.captureReady = true;
                                this.hideError();
                            }

                            requestAnimationFrame(detect);
                        }).catch(() => {
                            if (this.streamActive && !this.captured) {
                                requestAnimationFrame(detect);
                            }
                        });
                    };
                    requestAnimationFrame(detect);
                },

                capturePhoto() {
                    if (!this.captureReady) {
                        this.showError('No face detected. Please ensure your face is visible and try again.');
                        return;
                    }

                    this.processing = true;
                    this.hideError();

                    const video = document.getElementById('video');
                    const canvas = document.getElementById('canvas');
                    const w = video.videoWidth || 640;
                    const h = video.videoHeight || 480;
                    const ctx = canvas.getContext('2d');

                    const captureFrame = () => {
                        canvas.width = w;
                        canvas.height = h;
                        ctx.drawImage(video, 0, 0, w, h);
                        return canvas.toDataURL('image/jpeg', 0.85);
                    };

                    // Capture 3 frames in quick succession for better matching
                    this.imageDataList = [];
                    setTimeout(() => {
                        this.imageDataList.push(captureFrame());
                        setTimeout(() => {
                            this.imageDataList.push(captureFrame());
                            setTimeout(() => {
                                this.imageDataList.push(captureFrame());
                                this.imageData = this.imageDataList[0];
                                this.captured = true;
                                this.processing = false;
                                this.stopStream();
                            }, 300);
                        }, 300);
                    }, 100);
                },

                stopStream() {
                    if (this.stream) {
                        this.stream.getTracks().forEach(t => t.stop());
                        this.stream = null;
                    }
                },

                retake() {
                    this.stopStream();
                    this.captured = false;
                    this.imageData = null;
                    this.imageDataList = [];
                    this.faceDetected = false;
                    this.captureReady = false;
                    this.streamActive = false;
                    this.faceStuck = false;
                    this.hideError();
                    setTimeout(() => this.startCamera(), 200);
                },

                async submitFace() {
                    if (!this.imageData || this.submitting) {
                        this.showError('No face captured. Please take a photo first.');
                        return;
                    }

                    this.submitting = true;
                    this.hideError();

                    try {
                        const response = await fetch('{{ route('register.face.store') }}', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                            body: JSON.stringify({ images: this.imageDataList })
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

        document.addEventListener('alpine:init', () => {
            Alpine.data('faceCapture', faceCapture);
        });
    </script>
</body>
</html>
