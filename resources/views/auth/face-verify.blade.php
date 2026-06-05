<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Face Verification - ADSSU Online Voting System</title>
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
        #video { transform: scaleX(-1); }
        #canvas { display: none; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-3 relative overflow-hidden antialiased">
    <div class="fixed inset-0 z-0">
        <img src="/images/background.webp" alt="" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-brand-900/60 backdrop-blur-[2px]"></div>
    </div>

    <div class="relative z-10 w-full max-w-sm fade-up">
        <div class="bg-white/95 backdrop-blur-xl rounded-2xl shadow-2xl overflow-hidden border border-white/50">
            <div class="bg-gradient-to-br from-brand-700 via-brand-600 to-brand-800 px-6 py-5 text-center relative overflow-hidden">
                <div class="relative">
                    <img src="/images/logo.jpg" alt="ADSSU Logo" class="w-16 h-16 rounded-full border-3 border-gold-400/50 shadow-xl mx-auto mb-2 object-cover bg-white">
                    <h2 class="text-gold-400 font-extrabold text-base tracking-[0.12em] uppercase">ADSSU</h2>
                    <h1 class="text-white font-bold text-sm mt-0.5">Step 3: Face Verification</h1>
                </div>
            </div>

            <div class="px-5 py-5">
                <div class="flex items-center justify-center gap-2 mb-4">
                    <span class="w-7 h-7 bg-brand-500 text-white rounded-full flex items-center justify-center text-xs font-bold">✓</span>
                    <div class="h-px w-8 bg-gray-300"></div>
                    <span class="w-7 h-7 bg-brand-500 text-white rounded-full flex items-center justify-center text-xs font-bold">✓</span>
                    <div class="h-px w-8 bg-gray-300"></div>
                    <span class="w-7 h-7 bg-brand-500 text-white rounded-full flex items-center justify-center text-xs font-bold">3</span>
                </div>

                <p class="text-gray-600 text-sm text-center mb-4 font-medium">
                    Look at the camera and capture your face to verify your identity.
                </p>

                <div id="error-msg" class="bg-red-50 text-red-700 rounded-xl px-3 py-2.5 mb-4 text-xs font-semibold border border-red-100 hidden"></div>

                <div x-data="faceVerify()">
                    <div class="relative bg-gray-900 rounded-2xl overflow-hidden aspect-[4/3] mb-4 flex items-center justify-center">
                        <video id="video" autoplay playsinline muted
                            class="w-full h-full object-cover"
                            :class="{ 'hidden': !streamActive }"></video>
                        <div x-show="!streamActive" class="text-center p-6">
                            <div class="w-16 h-16 bg-gray-700 rounded-full flex items-center justify-center mx-auto mb-3">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </div>
                            <p class="text-gray-400 text-sm font-medium">Click "Start Camera" to begin</p>
                        </div>
                    </div>

                    <canvas id="canvas"></canvas>

                    <div class="flex gap-3">
                        <button x-show="!streamActive" @click="startCamera()"
                            class="flex-1 bg-gradient-to-r from-brand-600 to-brand-700 text-white rounded-xl py-3 font-bold text-sm hover:from-brand-700 hover:to-brand-800 transition-all shadow-lg shadow-brand-600/25">
                            Start Camera
                        </button>
                        <button x-show="streamActive && !captured" @click="capture()" :disabled="processing"
                            class="flex-1 bg-gradient-to-r from-brand-600 to-brand-700 text-white rounded-xl py-3 font-bold text-sm hover:from-brand-700 hover:to-brand-800 transition-all shadow-lg shadow-brand-600/25 disabled:opacity-50">
                            <span x-show="!processing">Capture & Verify</span>
                            <span x-show="processing" x-cloak>Processing...</span>
                        </button>
                        <button x-show="streamActive && captured" @click="retake()"
                            class="px-5 bg-gray-200 text-gray-700 rounded-xl py-3 font-bold text-sm hover:bg-gray-300 transition">
                            Retake
                        </button>
                        <button x-show="streamActive && captured" @click="submitVerify()" :disabled="submitting"
                            class="flex-1 bg-gradient-to-r from-brand-600 to-brand-700 text-white rounded-xl py-3 font-bold text-sm hover:from-brand-700 hover:to-brand-800 transition-all shadow-lg shadow-brand-600/25 disabled:opacity-50">
                            <span x-show="!submitting">Verify & Login →</span>
                            <span x-show="submitting" x-cloak>Verifying...</span>
                        </button>
                    </div>
                </div>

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
        function faceVerify() {
            return {
                stream: null,
                streamActive: false,
                captured: false,
                processing: false,
                submitting: false,
                imageData: null,

                async startCamera() {
                    try {
                        this.stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 480 } } });
                        const video = document.getElementById('video');
                        video.srcObject = this.stream;
                        this.streamActive = true;
                    } catch (e) {
                        this.showError('Camera access denied. Please allow camera permission.');
                    }
                },

                capture() {
                    const video = document.getElementById('video');
                    const canvas = document.getElementById('canvas');
                    canvas.width = video.videoWidth;
                    canvas.height = video.videoHeight;
                    const ctx = canvas.getContext('2d');
                    ctx.scale(-1, 1);
                    ctx.drawImage(video, -canvas.width, 0, canvas.width, canvas.height);
                    this.imageData = canvas.toDataURL('image/jpeg', 0.8);
                    this.captured = true;
                },

                retake() {
                    this.captured = false;
                    this.imageData = null;
                    this.hideError();
                },

                async submitVerify() {
                    if (!this.imageData || this.submitting) return;
                    this.submitting = true;
                    this.hideError();

                    try {
                        const response = await fetch('{{ route('login.face.verify') }}', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                            body: JSON.stringify({ image: this.imageData })
                        });

                        const data = await response.json();
                        if (data.success) {
                            window.location.href = data.redirect;
                        } else {
                            this.showError(data.message || 'Face verification failed.');
                            this.captured = false;
                            this.imageData = null;
                            this.submitting = false;
                        }
                    } catch (e) {
                        this.showError('Network error. Please try again.');
                        this.submitting = false;
                    }
                },

                showError(msg) {
                    const el = document.getElementById('error-msg');
                    el.textContent = msg;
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
