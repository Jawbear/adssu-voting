@extends('layouts.app')
@section('title', $election->title . ' Results - ADSSU')

@section('content')
<div class="flex flex-wrap gap-3 mb-6 no-print fade-up">
    <a href="{{ route('results.index') }}" class="inline-flex items-center gap-2 bg-white border-2 border-dark-200 px-5 py-2.5 rounded-2xl font-semibold text-sm text-dark-600 hover:bg-dark-50 transition-all btn-lift">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back
    </a>
    @if(auth()->user()->isAdminOrAbove())
        <button onclick="window.print()" class="bg-gradient-to-r from-gold-500 to-gold-600 text-dark-900 px-5 py-2.5 rounded-2xl font-bold text-sm hover:from-gold-600 hover:to-gold-700 transition-all shadow-md shadow-gold-500/20 btn-lift flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg> Print Report
        </button>
    @endif
</div>

{{-- Title --}}
<div class="bg-white rounded-2xl border border-dark-200/60 shadow-glass overflow-hidden mb-6 fade-up">
    <div class="bg-gradient-to-r from-brand-700 to-brand-600 px-5 py-5 text-center">
        <h2 class="text-white font-extrabold text-xl">{{ $election->title }}</h2>
        <p class="text-brand-200 text-xs mt-1 font-medium">Official Election Results</p>
        @if($election->programs && $election->programs->count() > 0)
            <div class="flex flex-wrap gap-1 mt-2 justify-center">
                @foreach($election->programs as $prog)
                    <span class="bg-white/15 text-white/90 px-2 py-0.5 rounded-md text-[9px] font-bold tracking-wide border border-white/10">{{ $prog->abbreviation }}</span>
                @endforeach
            </div>
        @else
            <div class="mt-2">
                <span class="bg-gold-500/20 text-gold-200 px-2 py-0.5 rounded-md text-[9px] font-bold tracking-wide border border-gold-400/20">ALL PROGRAMS</span>
            </div>
        @endif
    </div>
</div>

{{-- Stats --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
    <div class="bg-gradient-to-br from-brand-600 to-brand-700 text-white rounded-2xl p-6 text-center shadow-xl shadow-brand-600/15 fade-up fade-up-delay-1 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-20 h-20 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/2"></div>
        <div class="relative">
            <div class="text-3xl mb-2"><svg class="w-8 h-8 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg></div>
            <h3 class="text-3xl font-black">{{ $stats['total_voters'] }}</h3>
            <p class="text-brand-200 text-xs font-semibold mt-1 uppercase tracking-wider">Votes Cast</p>
        </div>
    </div>
    <div class="bg-gradient-to-br from-gold-500 to-gold-600 text-dark-900 rounded-2xl p-6 text-center shadow-xl shadow-gold-500/15 fade-up fade-up-delay-2 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-20 h-20 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/2"></div>
        <div class="relative">
            <div class="text-3xl mb-2"><svg class="w-8 h-8 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg></div>
            <h3 class="text-3xl font-black">{{ $stats['eligible_voters'] }}</h3>
            <p class="text-dark-700 text-xs font-semibold mt-1 uppercase tracking-wider">Eligible Voters</p>
        </div>
    </div>
    <div class="bg-white border-2 border-brand-500 text-brand-700 rounded-2xl p-6 text-center shadow-glow fade-up fade-up-delay-3 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-20 h-20 bg-brand-50 rounded-full -translate-y-1/2 translate-x-1/2"></div>
        <div class="relative">
            <div class="text-3xl mb-2"><svg class="w-8 h-8 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg></div>
            <h3 class="text-3xl font-black">{{ $stats['turnout'] }}%</h3>
            <p class="text-brand-600 text-xs font-semibold mt-1 uppercase tracking-wider">Voter Turnout</p>
        </div>
    </div>
</div>

{{-- Results by Position --}}
@php $posIdx = 0; @endphp
@foreach($grouped as $positionTitle => $candidates)
    @php
        $maxVotes = collect($candidates)->max('vote_count') ?: 1;
        $posIdx++;
    @endphp
    <div class="bg-white rounded-2xl border border-dark-200/60 shadow-glass overflow-hidden mb-5 fade-up" style="animation-delay: {{ $posIdx * 0.15 }}s">
        <div class="bg-gradient-to-r from-dark-800 to-dark-700 px-5 py-3.5 flex items-center gap-3">
            <div class="w-8 h-8 bg-white/10 rounded-lg flex items-center justify-center"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg></div>
            <h3 class="text-white font-bold text-sm">{{ $positionTitle }}</h3>
        </div>
        <div class="p-5 space-y-4">
            @foreach($candidates as $idx => $c)
                <div class="flex items-center gap-4 {{ $idx === 0 ? 'bg-brand-50/60 border border-brand-100 rounded-2xl p-4' : 'px-4 py-2' }}">
                    {{-- Rank --}}
                    <div class="flex-shrink-0 w-10 text-center">
                        @if($idx === 0)
                            <span class="text-2xl text-gold-500"><svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg></span>
                        @else
                            <span class="text-lg font-bold text-dark-400">{{ $idx + 1 }}</span>
                        @endif
                    </div>

                    {{-- Avatar --}}
                    <div class="w-11 h-11 rounded-xl flex items-center justify-center text-white font-bold text-sm shadow-md flex-shrink-0
                        {{ $idx === 0 ? 'bg-gradient-to-br from-gold-400 to-gold-600' : 'bg-gradient-to-br from-dark-300 to-dark-400' }}">
                        {{ strtoupper(substr($c->candidate_name, 0, 1)) }}
                    </div>

                    {{-- Info + Progress --}}
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="font-bold text-dark-900 text-sm truncate {{ $idx === 0 ? 'text-base' : '' }}">{{ $c->candidate_name }}</span>
                            @if($idx === 0)
                                <span class="bg-gradient-to-r from-gold-400 to-gold-500 text-dark-900 px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase tracking-wide shadow-sm flex-shrink-0">Winner</span>
                            @endif
                        </div>
                        <p class="text-dark-400 text-xs mb-2">{{ $c->party ?: 'Independent' }}</p>
                        {{-- Progress bar --}}
                        <div class="w-full bg-dark-100 rounded-full h-2.5 overflow-hidden">
                            <div class="h-full rounded-full progress-bar {{ $idx === 0 ? 'bg-gradient-to-r from-brand-500 to-brand-400' : 'bg-dark-300' }}"
                                style="width: {{ $maxVotes > 0 ? round(($c->vote_count / $maxVotes) * 100) : 0 }}%"></div>
                        </div>
                    </div>

                    {{-- Vote count --}}
                    <div class="flex-shrink-0">
                        <span class="inline-block px-3.5 py-1.5 rounded-xl font-extrabold text-sm
                            {{ $idx === 0 ? 'bg-gradient-to-r from-brand-600 to-brand-700 text-white shadow-md shadow-brand-600/20' : 'bg-dark-100 text-dark-600' }}">
                            {{ $c->vote_count }}
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endforeach
@endsection
