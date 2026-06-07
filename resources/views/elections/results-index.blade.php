@extends('layouts.app')
@section('title', 'Election Results - ADSSU')

@section('content')
<div x-data="{ search: '' }" class="fade-up">
    <div class="mb-8">
        <h2 class="text-2xl sm:text-3xl font-extrabold text-white">Election Results</h2>
        <p class="text-white/60 text-sm mt-1">View voting outcomes and statistics</p>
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
                <div x-show="search === '' || '{{ addslashes(strtolower($election->title)) }}'.includes(search.toLowerCase())" class="bg-white rounded-2xl border border-dark-200/60 shadow-glass overflow-hidden card-hover fade-up" style="animation-delay: {{ $idx * 0.1 }}s">
                    <div class="bg-gradient-to-r from-brand-700 to-brand-600 px-5 py-4">
                        <div class="flex justify-between items-center gap-2 mb-1">
                            <h3 class="text-white font-bold text-sm truncate">{{ $election->title }}</h3>
                            <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wider border flex-shrink-0 {{ $election->status === 'closed' ? 'bg-white/10 text-white/70 border-white/20' : 'bg-emerald-400/20 text-emerald-100 border-emerald-400/30' }}">{{ $election->status }}</span>
                        </div>
                        @if($election->programs && $election->programs->count() > 0)
                            <div class="flex flex-wrap gap-1 mt-1">
                                @foreach($election->programs->take(3) as $prog)
                                    <span class="bg-white/15 text-white/90 px-2 py-0.5 rounded-md text-[9px] font-bold tracking-wide border border-white/10">{{ $prog->abbreviation }}</span>
                                @endforeach
                                @if($election->programs->count() > 3)
                                    <span class="bg-white/10 text-white/70 px-2 py-0.5 rounded-md text-[9px] font-bold">+{{ $election->programs->count() - 3 }} more</span>
                                @endif
                            </div>
                        @else
                            <div class="mt-1">
                                <span class="bg-gold-500/20 text-gold-200 px-2 py-0.5 rounded-md text-[9px] font-bold tracking-wide border border-gold-400/20">ALL PROGRAMS</span>
                            </div>
                        @endif
                    </div>
                    <div class="p-5">
                        <p class="text-dark-500 text-sm min-h-[44px] mb-5">{{ $election->description ?: 'No description' }}</p>
                        <a href="{{ route('results.show', $election) }}" class="block bg-gradient-to-r from-brand-600 to-brand-700 text-white text-center py-3 rounded-xl font-bold text-sm hover:from-brand-700 hover:to-brand-800 transition-all shadow-md shadow-brand-600/20 btn-lift">
                            View Results
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-3xl border border-dark-200/60 shadow-glass text-center py-20 px-8">
            <div class="w-20 h-20 bg-dark-100 rounded-2xl flex items-center justify-center mx-auto mb-5"><svg class="w-10 h-10 text-dark-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg></div>
            <h3 class="text-xl font-extrabold text-dark-900 mb-2">No Results Available</h3>
            <p class="text-dark-400 max-w-sm mx-auto">Election results will appear here once voting is complete.</p>
        </div>
    @endif
</div>
@endsection
