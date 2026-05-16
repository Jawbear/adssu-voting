@extends('layouts.app')
@section('title', 'Vote - ' . $election->title . ' - ADSSU')

@section('content')
<a href="{{ route('elections.index') }}" class="inline-flex items-center gap-2 bg-white border-2 border-dark-200 px-5 py-2.5 rounded-2xl font-semibold text-sm text-dark-600 hover:bg-dark-50 transition-all mb-6 btn-lift">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
    Back to Elections
</a>

{{-- Election Info --}}
<div class="bg-white rounded-2xl border border-dark-200/60 shadow-glass overflow-hidden mb-6 fade-up">
    <div class="bg-gradient-to-r from-brand-700 to-brand-600 px-5 py-4">
        <h2 class="text-white font-bold text-lg">{{ $election->title }}</h2>
        {{-- Program restriction info --}}
        @if($election->programs->count() > 0)
            <div class="flex flex-wrap gap-1 mt-2">
                @foreach($election->programs as $prog)
                    <span class="bg-white/15 text-white/90 px-2 py-0.5 rounded-md text-[9px] font-bold tracking-wide border border-white/10">{{ $prog->abbreviation }}</span>
                @endforeach
            </div>
        @else
            <div class="mt-2">
                <span class="bg-gold-500/20 text-gold-200 px-2 py-0.5 rounded-md text-[9px] font-bold tracking-wide border border-gold-400/20">OPEN TO ALL PROGRAMS</span>
            </div>
        @endif
    </div>
    <div class="px-5 py-3 bg-dark-50/50"><p class="text-dark-500 text-sm">{{ $election->description }}</p></div>
</div>

@if($hasVoted)
    {{-- Already Voted --}}
    <div class="bg-white rounded-3xl border border-dark-200/60 shadow-glass text-center py-20 px-8 fade-up">
        <div class="w-24 h-24 bg-brand-50 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-glow"><svg class="w-12 h-12 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
        <h3 class="text-2xl font-extrabold text-brand-700 mb-3">Thank You for Voting!</h3>
        <p class="text-dark-400 max-w-md mx-auto">Your vote has been securely recorded. Results will be available when the election closes.</p>
        <a href="{{ route('results.index') }}" class="inline-block mt-6 bg-brand-50 text-brand-700 px-6 py-3 rounded-2xl font-bold text-sm hover:bg-brand-100 transition">View Results →</a>
    </div>
@else
    {{-- Ballot --}}
    <form action="{{ route('elections.submitVote', $election) }}" method="POST" id="voteForm">
        @csrf
        @foreach($election->positions as $idx => $position)
            <div class="bg-white rounded-2xl border border-dark-200/60 shadow-glass overflow-hidden mb-5 fade-up" style="animation-delay: {{ ($idx + 1) * 0.1 }}s">
                <div class="bg-gradient-to-r from-dark-800 to-dark-700 px-5 py-3.5 flex items-center gap-3">
                    <div class="w-8 h-8 bg-white/10 rounded-lg flex items-center justify-center"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg></div>
                    <div>
                        <h3 class="text-white font-bold text-sm">{{ $position->title }}</h3>
                        <p class="text-dark-400 text-xs">Select one candidate</p>
                    </div>
                </div>
                <div class="p-4 sm:p-5 space-y-3">
                    @foreach($position->candidates as $candidate)
                        <label class="block cursor-pointer group">
                            <input type="radio" name="votes[{{ $position->id }}]" value="{{ $candidate->id }}" class="opacity-0 absolute w-4 h-4 peer">
                            <div class="border-2 border-dark-200 rounded-2xl p-4 sm:p-5 peer-checked:border-brand-500 peer-checked:bg-brand-50/50 peer-checked:shadow-glow transition-all duration-300 hover:border-dark-300 group-hover:shadow-md">
                                <div class="flex items-start gap-3 sm:gap-4">
                                    {{-- Radio indicator --}}
                                    <div class="w-6 h-6 mt-0.5 rounded-full border-2 border-dark-300 flex-shrink-0 flex items-center justify-center peer-checked:border-brand-500 transition-all group-has-[:checked]:border-brand-500 relative">
                                        <div class="w-3 h-3 rounded-full bg-brand-500 scale-0 peer-checked:scale-100 transition-transform hidden"></div>
                                    </div>
                                    {{-- Avatar --}}
                                    <div class="w-12 h-12 bg-gradient-to-br from-brand-400 to-brand-600 rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-md flex-shrink-0">
                                        {{ strtoupper(substr($candidate->full_name, 0, 1)) }}
                                    </div>
                                    {{-- Info --}}
                                    <div class="flex-1 min-w-0">
                                        <h4 class="font-bold text-dark-900 text-base">{{ $candidate->full_name }}</h4>
                                        <span class="inline-block bg-brand-50 text-brand-700 px-2.5 py-0.5 rounded-lg text-xs font-bold mt-1">{{ $candidate->party ?: 'Independent' }}</span>
                                        @if($candidate->platform)
                                            <p class="text-dark-500 text-sm mt-2 leading-relaxed">{{ $candidate->platform }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </label>
                    @endforeach
                </div>
                @error('votes.' . $position->id)
                    <div class="px-5 py-3 bg-red-50 border-t border-red-100 text-red-600 text-sm font-semibold flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        Please select a candidate for {{ $position->title }}.
                    </div>
                @enderror
            </div>
        @endforeach        <div class="bg-white rounded-2xl border border-dark-200/60 shadow-glass p-6 sm:p-8 text-center fade-up">
            <p class="text-dark-500 mb-6 text-sm">Review your selections carefully. <strong class="text-dark-700">This action cannot be undone.</strong></p>
            <button type="button" id="submitBtn"
                class="bg-gradient-to-r from-gold-500 to-gold-600 text-dark-900 px-12 py-4 rounded-2xl font-extrabold text-base hover:from-gold-600 hover:to-gold-700 transition-all shadow-xl shadow-gold-500/25 hover:shadow-gold-500/40 hover:-translate-y-0.5 active:translate-y-0 disabled:opacity-40 disabled:cursor-not-allowed disabled:hover:translate-y-0">
                Submit My Vote
            </button>
        </div>
    </form>

    {{-- Validation Error Popup --}}
    <div id="errorModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeErrorModal()"></div>
        <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-sm overflow-hidden border border-gray-100">
            <div class="p-6 text-center">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <h3 class="text-gray-900 font-bold text-lg mb-2">Incomplete Ballot</h3>
                <p class="text-gray-500 text-sm mb-5">Please select a candidate for <strong>every position</strong> before submitting your vote.</p>
                <button onclick="closeErrorModal()" class="bg-gradient-to-r from-brand-600 to-brand-700 text-white px-8 py-3 rounded-xl font-bold text-sm hover:from-brand-700 hover:to-brand-800 transition-all shadow-lg">
                    Got it
                </button>
            </div>
        </div>
    </div>

    {{-- Confirmation Popup --}}
    <div id="confirmModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeConfirmModal()"></div>
        <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-sm overflow-hidden border border-gray-100">
            <div class="bg-gradient-to-r from-brand-700 to-brand-600 px-6 py-4 text-center">
                <div class="w-14 h-14 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-2">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="text-white font-bold text-lg">Submit Your Vote?</h3>
                <p class="text-brand-200 text-sm mt-1">This action cannot be undone.</p>
            </div>
            <div class="p-6 flex gap-3">
                <button onclick="closeConfirmModal()"
                    class="flex-1 bg-gray-100 text-gray-700 py-3 rounded-xl font-bold text-sm hover:bg-gray-200 transition-all">
                    Cancel
                </button>
                <button onclick="confirmSubmit()"
                    class="flex-1 bg-gradient-to-r from-gold-500 to-gold-600 text-dark-900 py-3 rounded-xl font-extrabold text-sm hover:from-gold-600 hover:to-gold-700 transition-all shadow-lg shadow-gold-500/25">
                    Yes, Submit
                </button>
            </div>
        </div>
    </div>
@endif
@endsection

@section('scripts')
<script>
    // Handle custom radio button styling
    document.querySelectorAll('input[type="radio"]').forEach(radio => {
        radio.addEventListener('change', function() {
            document.querySelectorAll(`input[name="${this.name}"]`).forEach(r => {
                const card = r.closest('label').querySelector('.border-2');
                const dot = card.querySelector('.w-3');
                card.classList.remove('border-brand-500', 'bg-brand-50/50', 'shadow-glow');
                card.classList.add('border-dark-200');
                if(dot) dot.classList.add('hidden');
            });
            const card = this.closest('label').querySelector('.border-2');
            const dot = card.querySelector('.w-3');
            card.classList.add('border-brand-500', 'bg-brand-50/50', 'shadow-glow');
            card.classList.remove('border-dark-200');
            if(dot) { dot.classList.remove('hidden'); dot.classList.remove('scale-0'); }
        });
    });

    function closeErrorModal() {
        document.getElementById('errorModal').classList.add('hidden');
        document.getElementById('errorModal').classList.remove('flex');
    }
    function closeConfirmModal() {
        document.getElementById('confirmModal').classList.add('hidden');
        document.getElementById('confirmModal').classList.remove('flex');
    }
    function confirmSubmit() {
        closeConfirmModal();
        document.getElementById('voteForm').submit();
    }

    // Submit button click
    document.getElementById('submitBtn').addEventListener('click', function() {
        let isValid = true;
        let firstMissedPosition = null;

        const positions = document.querySelectorAll('.bg-white.rounded-2xl.border.border-dark-200\\/60.shadow-glass.overflow-hidden.mb-5.fade-up');

        positions.forEach(positionBlock => {
            const radios = positionBlock.querySelectorAll('input[type="radio"]');
            if(radios.length > 0) {
                const name = radios[0].name;
                const isChecked = document.querySelector(`input[name="${name}"]:checked`);

                if (!isChecked) {
                    isValid = false;
                    if (!firstMissedPosition) firstMissedPosition = positionBlock;
                    positionBlock.style.borderColor = '#ef4444';
                    positionBlock.style.boxShadow = '0 0 15px rgba(239, 68, 68, 0.2)';
                } else {
                    positionBlock.style.borderColor = '';
                    positionBlock.style.boxShadow = '';
                }
            }
        });

        if (!isValid) {
            document.getElementById('errorModal').classList.remove('hidden');
            document.getElementById('errorModal').classList.add('flex');
            if (firstMissedPosition) {
                firstMissedPosition.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        } else {
            document.getElementById('confirmModal').classList.remove('hidden');
            document.getElementById('confirmModal').classList.add('flex');
        }
    });
</script>
@endsection
