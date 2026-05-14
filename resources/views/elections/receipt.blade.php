@extends('layouts.app')
@section('title', 'Voting Receipt - ADSSU')

@section('content')
<div class="max-w-2xl mx-auto py-8 fade-up">
    <div class="bg-white rounded-2xl border border-dark-200/60 shadow-glass overflow-hidden">
        {{-- Success Header --}}
        <div class="bg-gradient-to-r from-brand-700 to-brand-600 px-6 py-8 text-center text-white no-print">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-white/20 mb-4">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <h2 class="font-extrabold text-2xl">Vote Submitted Successfully</h2>
            <p class="text-brand-200 mt-2 font-medium">Thank you for participating in the election.</p>
        </div>

        {{-- Print Header (Hidden on screen) --}}
        <div class="hidden print:block text-center pt-8 pb-4">
            <img src="/images/addsu.webp" alt="ADSSU Logo" class="w-16 h-16 mx-auto mb-2">
            <h1 class="text-lg font-bold text-gray-900 uppercase">Agusan Del Sur State University</h1>
            <h2 class="text-md font-semibold text-gray-700">Official Voting Receipt</h2>
        </div>

        {{-- Receipt Content --}}
        <div class="p-8">
            <div class="text-center mb-8">
                <p class="text-sm text-gray-500 font-medium uppercase tracking-wider mb-1">Reference Code</p>
                <div class="bg-gray-50 border border-gray-200 rounded-lg py-3 px-4 inline-block">
                    <span class="text-xl font-mono font-bold text-gray-900">{{ $referenceCode }}</span>
                </div>
            </div>

            <div class="flex flex-col md:flex-row items-center justify-center gap-10">
                <div class="bg-white p-3 border-2 border-gray-100 rounded-xl shadow-sm">
                    <div id="qrcode"></div>
                </div>
                
                <div class="text-center md:text-left space-y-3">
                    <div>
                        <p class="text-xs text-gray-500 uppercase font-semibold">Election</p>
                        <p class="text-gray-900 font-medium">{{ $election->title }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase font-semibold">Voter Name</p>
                        <p class="text-gray-900 font-medium">{{ $user->full_name }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase font-semibold">Date & Time</p>
                        <p class="text-gray-900 font-medium">{{ $vote->created_at->format('F d, Y — h:i A') }}</p>
                    </div>
                    <p class="text-sm text-brand-600 font-semibold bg-brand-50 inline-block px-3 py-1 rounded-md mt-2">
                        Status: Vote Submitted
                    </p>
                </div>
            </div>

            <div class="text-center mt-10 no-print">
                <p class="text-sm text-gray-500 mb-6">Scan this QR code to verify your voting receipt.</p>
                
                <div class="flex justify-center gap-4">
                    <a href="{{ route('dashboard') }}" class="btn-lift px-6 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-xl transition-all">
                        Return Home
                    </a>
                    <button onclick="window.print()" class="btn-lift px-6 py-2.5 bg-brand-600 hover:bg-brand-700 text-white font-semibold rounded-xl shadow-md shadow-brand-600/30 transition-all flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                        </svg>
                        Print Receipt
                    </button>
                </div>
            </div>
            
            {{-- Print Footer --}}
            <div class="hidden print:block text-center mt-12 text-xs text-gray-500">
                <p>This is a system generated receipt. Retain this for your records.</p>
                <p>Scan the QR code to verify authenticity.</p>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var qrcodeEl = document.getElementById('qrcode');
        if (qrcodeEl) {
            new QRCode(qrcodeEl, {
                text: @json($verifyUrl),
                width: 160,
                height: 160,
                colorDark: "#111827",
                colorLight: "#ffffff",
                correctLevel: QRCode.CorrectLevel.M
            });
        }
    });
</script>
<style>
    @media print {
        body { background: white !important; }
        .no-print, nav, aside, footer { display: none !important; }
        .max-w-2xl { max-width: 100% !important; margin: 0 !important; box-shadow: none !important; border: none !important; }
        .print\:block { display: block !important; }
    }
</style>
@endsection
