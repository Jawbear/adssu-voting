@extends('layouts.app')
@section('title', 'Cast Your Vote - ADSSU')

@section('content')
<div x-data="{ search: '' }" class="fade-up">
    <div class="mb-8">
        <h2 class="text-2xl sm:text-3xl font-extrabold text-white">Cast Your Vote</h2>
        <p class="text-white/60 text-sm mt-1">Select an active election to participate</p>
    </div>

    {{-- Search --}}
    <div class="mb-6">
        <div class="relative max-w-md">
            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-dark-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" x-model="search" placeholder="Search elections by title..." class="w-full bg-white border-2 border-dark-200 rounded-2xl pl-11 pr-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 transition-all font-medium">
        </div>
    </div>

    @if($elections->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($elections as $idx => $election)
                <a x-show="search === '' || '{{ addslashes(strtolower($election->title)) }}'.includes(search.toLowerCase())" href="{{ route('elections.vote', $election) }}" class="group block bg-white rounded-2xl border border-dark-200/60 shadow-glass overflow-hidden card-hover fade-up" style="animation-delay: {{ $idx * 0.1 }}s">
                    <div class="bg-gradient-to-r from-brand-700 to-brand-600 px-5 py-4 relative overflow-hidden">
                        <div class="absolute inset-0 bg-white/0 group-hover:bg-white/5 transition-all duration-300"></div>
                        <h3 class="text-white font-bold text-base relative">{{ $election->title }}</h3>
                        {{-- Program badge --}}
                        @if($election->programs && $election->programs->count() > 0)
                            <div class="relative flex flex-wrap gap-1 mt-2">
                                @foreach($election->programs->take(3) as $prog)
                                    <span class="bg-white/15 text-white/90 px-2 py-0.5 rounded-md text-[9px] font-bold tracking-wide border border-white/10">{{ $prog->abbreviation }}</span>
                                @endforeach
                                @if($election->programs->count() > 3)
                                    <span class="bg-white/10 text-white/70 px-2 py-0.5 rounded-md text-[9px] font-bold">+{{ $election->programs->count() - 3 }} more</span>
                                @endif
                            </div>
                        @else
                            <div class="relative mt-2">
                                <span class="bg-gold-500/20 text-gold-200 px-2 py-0.5 rounded-md text-[9px] font-bold tracking-wide border border-gold-400/20">ALL PROGRAMS</span>
                            </div>
                        @endif
                    </div>
                    <div class="p-5">
                        <p class="text-dark-500 text-sm min-h-[44px] mb-4 leading-relaxed">{{ $election->description }}</p>
                        <div class="bg-brand-50/50 border border-brand-100 rounded-xl p-3.5 mb-5">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-xs text-brand-600"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></span>
                                <span class="text-[10px] font-bold uppercase tracking-wider text-brand-700">Voting Period</span>
                            </div>
                            <p class="text-sm font-bold text-brand-800">{{ $election->start_date->format('M d') }} — {{ $election->end_date->format('M d, Y') }}</p>
                        </div>
                        <div class="bg-gradient-to-r from-gold-500 to-gold-600 text-dark-900 text-center py-3 rounded-xl font-bold text-sm group-hover:from-gold-600 group-hover:to-gold-700 transition-all shadow-md shadow-gold-500/20 group-hover:shadow-gold-500/30">
                            Cast Your Vote →
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-3xl border border-dark-200/60 shadow-glass text-center py-20 px-8">
            <div class="w-20 h-20 bg-brand-50 rounded-2xl flex items-center justify-center mx-auto mb-5"><svg class="w-10 h-10 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
            <h3 class="text-xl font-extrabold text-dark-900 mb-2">No Active Elections</h3>
            <p class="text-dark-400 max-w-sm mx-auto">There are no active elections available for your program at the moment. Check back later when elections are open for voting.</p>
        </div>
    @endif
</div>
@endsection
