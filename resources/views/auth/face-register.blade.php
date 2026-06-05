<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Face Registration - ADSSU Online Voting System</title>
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
        @keyframes pulse-ring { 0% { transform: scale(1); opacity: 0.6; } 50% { transform: scale(1.05); opacity: 0.3; } 100% { transform: scale(1); opacity: 0.6; } }
        .fade-up { animation: fadeUp 0.6s ease-out both; }
        .pulse-ring { animation: pulse-ring 2s ease-in-out infinite; }
        #video { transform: scaleX(-1); }
        #canvas { display: none; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-brand-900 via-brand-800 to-brand-900 flex items-center justify-center p-4 relative overflow-hidden antialiased">
    <div class="relative z-10 w-full max-w-md fade-up">
        <div class="bg-white/95 backdrop-blur-xl rounded-3xl shadow-2xl overflow-hidden border border-white/50">
            <div class="bg-gradient-to-br from-brand-700 via-brand-600 to-brand-800 px-6 py-5 text-center relative">
                <img src="/images/logo.jpg" alt="ADSSU Logo" class="w-16 h-16 rounded-full border-3 border-gold-400/50 shadow-xl mx-auto mb-2 object-cover bg-white">
                <h2 class="text-gold-400 font-extrabold text-sm tracking-[0.12em] uppercase">ADSSU</h2>
                <h1 class="text-white font-bold text-sm mt-0.5">Face Registration</h1>
            </div>

            <div class="px-6 py-5">
                @if(session('success'))
                    <div class="bg-brand-50 text-brand-700 rounded-xl px-3 py-2.5 mb-4 text-xs font-semibold flex items-center gap-2 border border-brand-100">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('info'))
                    <div class="bg-blue-50 text-blue-700 rounded-xl px-3 py-2.5 mb-4 text-xs font-semibold flex items-center gap-2 border border-blue-100">
                        {{ session('info') }}
                    </div>
                @endif

                <div id="error-msg" class="bg-red-50 text-red-700 rounded-xl px-3 py-2.5 mb-4 text-xs font-semibold border border-red-100 hidden"></div>

                <div x-data="faceCapture()">
                    <div class="relative bg-gray-900 rounded-2xl overflow-hidden aspect-[4/3] mb-4 flex items-center justify-center" :class="{ 'ring-3 ring-brand-400': capturing }">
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
                            <span x-show="!processing">Capture Face</span>
                            <span x-show="processing" x-cloak>Processing...</span>
                        </button>
                        <button x-show="streamActive && captured" @click="retake()"
                            class="px-5 bg-gray-200 text-gray-700 rounded-xl py-3 font-bold text-sm hover:bg-gray-300 transition">
                            Retake
                        </button>
                        <button x-show="streamActive && captured" @click="submitFace()" :disabled="submitting"
                            class="flex-1 bg-gradient-to-r from-brand-600 to-brand-700 text-white rounded-xl py-3 font-bold text-sm hover:from-brand-700 hover:to-brand-800 transition-all shadow-lg shadow-brand-600/25 disabled:opacity-50">
                            <span x-show="!submitting">Save & Continue →</span>
                            <span x-show="submitting" x-cloak>Saving...</span>
                        </button>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t border-gray-100 text-center">
                    <a href="{{ route('register.face.skip') }}" class="text-gray-500 text-xs font-medium hover:text-brand-600 transition">Skip for now →</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        function faceCapture() {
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

                async submitFace() {
                    if (!this.imageData || this.submitting) return;
                    this.submitting = true;
                    this.hideError();

                    try {
                        const response = await fetch('{{ route('register.face.store') }}', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                            body: JSON.stringify({ image: this.imageData })
                        });

                        const data = await response.json();
                        if (data.success) {
                            window.location.href = data.redirect;
                        } else {
                            this.showError(data.message || 'Face registration failed.');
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
