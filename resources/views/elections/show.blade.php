@extends('layouts.app')
@section('title', $election->title . ' - ADSSU')

@section('content')
<div x-data="{ showPositionModal: false, showCandidateModal: false, showProgramModal: false, selectedPositionId: null }">
    <a href="{{ route('elections.index') }}" class="inline-flex items-center gap-2 bg-white border-2 border-dark-200 px-5 py-2.5 rounded-2xl font-semibold text-sm text-dark-600 hover:bg-dark-50 hover:border-dark-300 transition-all mb-6 btn-lift">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to Elections
    </a>

    {{-- Election Info --}}
    <div class="bg-white rounded-2xl border border-dark-200/60 shadow-glass overflow-hidden mb-6 fade-up">
        <div class="bg-gradient-to-r from-brand-700 to-brand-600 px-5 py-4 flex flex-wrap justify-between items-center gap-3 relative">
            <div>
                <h2 class="text-white font-bold text-lg">{{ $election->title }}</h2>
                <p class="text-brand-200 text-xs mt-0.5">{{ $election->positions->count() }} positions • {{ $election->positions->sum(fn($p) => $p->candidates->count()) }} candidates</p>
                {{-- Program badges --}}
                @if($election->programs->count() > 0)
                    <div class="flex flex-wrap gap-1 mt-2">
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
            <div class="flex gap-2">
                <button @click="showProgramModal = true" class="bg-white/15 hover:bg-white/25 text-white px-4 py-2.5 rounded-xl font-bold text-sm transition-all border border-white/10 btn-lift flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                    Programs
                </button>
                <button @click="showPositionModal = true" class="bg-gradient-to-r from-gold-500 to-gold-600 text-dark-900 px-5 py-2.5 rounded-xl font-bold text-sm hover:from-gold-600 hover:to-gold-700 transition-all shadow-md shadow-gold-500/20 btn-lift flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    Add Position
                </button>
            </div>
        </div>
        @if($election->description)
            <div class="px-5 py-3 bg-dark-50/50 border-b border-dark-100">
                <p class="text-dark-500 text-sm">{{ $election->description }}</p>
            </div>
        @endif
    </div>

    {{-- Positions --}}
    @forelse($election->positions as $idx => $position)
        <div class="bg-white rounded-2xl border border-dark-200/60 shadow-glass overflow-hidden mb-5 fade-up" style="animation-delay: {{ ($idx + 1) * 0.1 }}s">
            <div class="bg-gradient-to-r from-dark-800 to-dark-700 px-5 py-3.5 flex flex-wrap justify-between items-center gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-white/10 rounded-lg flex items-center justify-center"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg></div>
                    <div>
                        <h3 class="text-white font-bold text-sm">{{ $position->title }}</h3>
                        <p class="text-dark-300 text-xs">{{ $position->candidates->count() }} candidate(s) • Max {{ $position->max_votes }} vote(s)</p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <button @click="showCandidateModal = true; selectedPositionId = {{ $position->id }}" class="bg-gold-500/20 hover:bg-gold-500/30 text-gold-300 px-3.5 py-1.5 rounded-lg font-bold text-xs transition flex items-center gap-1.5 border border-gold-500/20">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                        Candidate
                    </button>
                    <form action="{{ route('positions.destroy', $position) }}" method="POST" onsubmit="return confirm('Delete this position and all its candidates?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="bg-white/5 hover:bg-red-500/20 text-dark-400 hover:text-red-300 px-2.5 py-1.5 rounded-lg text-xs transition border border-white/10"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                    </form>
                </div>
            </div>

            @if($position->candidates->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[500px]">
                        <thead>
                            <tr class="bg-dark-50/80">
                                <th class="px-5 py-3 text-left text-[11px] font-bold uppercase tracking-wider text-dark-500">Candidate</th>
                                <th class="px-5 py-3 text-left text-[11px] font-bold uppercase tracking-wider text-dark-500">Party</th>
                                <th class="px-5 py-3 text-left text-[11px] font-bold uppercase tracking-wider text-dark-500">Platform</th>
                                <th class="px-5 py-3 text-left text-[11px] font-bold uppercase tracking-wider text-dark-500 w-16"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-dark-100">
                            @foreach($position->candidates as $candidate)
                                <tr class="hover:bg-brand-50/30 transition-colors">
                                    <td class="px-5 py-3.5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 bg-gradient-to-br from-brand-400 to-brand-600 rounded-xl flex items-center justify-center text-white text-xs font-bold shadow-sm">
                                                {{ strtoupper(substr($candidate->full_name, 0, 1)) }}
                                            </div>
                                            <span class="text-sm font-semibold text-dark-800">{{ $candidate->full_name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-3.5"><span class="bg-brand-50 text-brand-700 px-3 py-1 rounded-lg text-xs font-bold">{{ $candidate->party ?: 'Independent' }}</span></td>
                                    <td class="px-5 py-3.5 text-sm text-dark-500 max-w-[200px] truncate">{{ $candidate->platform }}</td>
                                    <td class="px-5 py-3.5">
                                        <form action="{{ route('candidates.destroy', $candidate) }}" method="POST" onsubmit="return confirm('Remove this candidate?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="bg-red-50 hover:bg-red-100 text-red-500 px-2.5 py-1.5 rounded-lg text-xs font-semibold transition"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="py-12 text-center">
                    <p class="text-dark-400 text-sm">No candidates added yet</p>
                </div>
            @endif
        </div>
    @empty
        <div class="bg-white rounded-3xl border border-dark-200/60 shadow-glass text-center py-16 px-8 fade-up">
            <div class="w-16 h-16 bg-dark-100 rounded-2xl flex items-center justify-center mx-auto mb-4"><svg class="w-8 h-8 text-dark-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg></div>
            <h4 class="text-lg font-bold text-dark-900 mb-2">No Positions Yet</h4>
            <p class="text-dark-400 text-sm max-w-sm mx-auto">Add positions like President, Vice President, Secretary, etc.</p>
        </div>
    @endforelse

    {{-- Position Modal --}}
    <div x-show="showPositionModal" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-dark-900/60 backdrop-blur-sm">
        <div @click.away="showPositionModal = false" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" class="bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden border border-dark-200/50">
            <div class="bg-gradient-to-r from-brand-700 to-brand-600 px-6 py-5 flex justify-between items-center">
                <h3 class="text-white font-bold text-lg">Add Position</h3>
                <button @click="showPositionModal = false" class="text-white/60 hover:text-white transition w-8 h-8 rounded-lg hover:bg-white/10 flex items-center justify-center">&times;</button>
            </div>
            <form action="{{ route('positions.store') }}" method="POST">
                @csrf
                <input type="hidden" name="election_id" value="{{ $election->id }}">
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-dark-700 font-semibold text-sm mb-2">Position Title</label>
                        <input type="text" name="title" required placeholder="e.g., President" class="w-full bg-dark-50 border-2 border-dark-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 transition-all font-medium">
                    </div>
                    <div>
                        <label class="block text-dark-700 font-semibold text-sm mb-2">Description</label>
                        <textarea name="description" rows="2" placeholder="Position responsibilities..." class="w-full bg-dark-50 border-2 border-dark-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 transition-all font-medium resize-none"></textarea>
                    </div>
                    <div>
                        <label class="block text-dark-700 font-semibold text-sm mb-2">Max Votes Allowed</label>
                        <input type="number" name="max_votes" value="1" min="1" class="w-full bg-dark-50 border-2 border-dark-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 transition-all font-medium">
                    </div>
                </div>
                <div class="bg-dark-50 px-6 py-4 flex gap-3 border-t border-dark-100">
                    <button type="button" @click="showPositionModal = false" class="flex-1 bg-white border-2 border-dark-200 py-3 rounded-2xl font-semibold text-sm text-dark-600 hover:bg-dark-50 transition">Cancel</button>
                    <button type="submit" class="flex-1 bg-gradient-to-r from-brand-600 to-brand-700 text-white py-3 rounded-2xl font-bold text-sm hover:from-brand-700 hover:to-brand-800 transition-all shadow-md shadow-brand-600/20">Save Position</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Candidate Modal --}}
    <div x-show="showCandidateModal" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-dark-900/60 backdrop-blur-sm">
        <div @click.away="showCandidateModal = false" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" class="bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden border border-dark-200/50">
            <div class="bg-gradient-to-r from-brand-700 to-brand-600 px-6 py-5 flex justify-between items-center">
                <h3 class="text-white font-bold text-lg">Add Candidate</h3>
                <button @click="showCandidateModal = false" class="text-white/60 hover:text-white transition w-8 h-8 rounded-lg hover:bg-white/10 flex items-center justify-center">&times;</button>
            </div>
            <form action="{{ route('candidates.store') }}" method="POST">
                @csrf
                <input type="hidden" name="position_id" x-bind:value="selectedPositionId">
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-dark-700 font-semibold text-sm mb-2">Full Name</label>
                        <input type="text" name="full_name" required placeholder="Candidate's full name" class="w-full bg-dark-50 border-2 border-dark-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 transition-all font-medium">
                    </div>
                    <div>
                        <label class="block text-dark-700 font-semibold text-sm mb-2">Party / Affiliation</label>
                        <input type="text" name="party" placeholder="e.g., Unity Party (optional)" class="w-full bg-dark-50 border-2 border-dark-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 transition-all font-medium">
                    </div>
                    <div>
                        <label class="block text-dark-700 font-semibold text-sm mb-2">Platform / Campaign Statement</label>
                        <textarea name="platform" rows="3" placeholder="Candidate's platform and goals..." class="w-full bg-dark-50 border-2 border-dark-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 transition-all font-medium resize-none"></textarea>
                    </div>
                </div>
                <div class="bg-dark-50 px-6 py-4 flex gap-3 border-t border-dark-100">
                    <button type="button" @click="showCandidateModal = false" class="flex-1 bg-white border-2 border-dark-200 py-3 rounded-2xl font-semibold text-sm text-dark-600 hover:bg-dark-50 transition">Cancel</button>
                    <button type="submit" class="flex-1 bg-gradient-to-r from-brand-600 to-brand-700 text-white py-3 rounded-2xl font-bold text-sm hover:from-brand-700 hover:to-brand-800 transition-all shadow-md shadow-brand-600/20">Save Candidate</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Program Restriction Modal --}}
    <div x-show="showProgramModal" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-dark-900/60 backdrop-blur-sm">
        <div @click.away="showProgramModal = false" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" class="bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden border border-dark-200/50 max-h-[90vh] flex flex-col">
            <div class="bg-gradient-to-r from-blue-600 to-blue-500 px-6 py-5 flex justify-between items-center flex-shrink-0">
                <h3 class="text-white font-bold text-lg flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                    Manage Eligible Programs
                </h3>
                <button @click="showProgramModal = false" class="text-white/60 hover:text-white transition w-8 h-8 rounded-lg hover:bg-white/10 flex items-center justify-center">&times;</button>
            </div>
            <form action="{{ route('elections.update', $election) }}" method="POST" class="flex flex-col overflow-hidden flex-1">
                @csrf
                @method('PUT')
                <input type="hidden" name="title" value="{{ $election->title }}">
                <input type="hidden" name="description" value="{{ $election->description }}">
                <input type="hidden" name="start_date" value="{{ $election->start_date->format('Y-m-d') }}">
                <input type="hidden" name="end_date" value="{{ $election->end_date->format('Y-m-d') }}">
                <input type="hidden" name="status" value="{{ $election->status }}">

                <div class="p-6 overflow-y-auto flex-1">
                    <p class="text-dark-500 text-sm mb-4">Select which programs can participate in this election. Leave all unchecked to make it open to <strong>all programs</strong>.</p>
                    <div class="bg-dark-50 border-2 border-dark-200 rounded-2xl p-3 space-y-1">
                        @php $currentCollege = ''; @endphp
                        @foreach($programs as $program)
                            @if($currentCollege !== $program->college)
                                @php $currentCollege = $program->college; @endphp
                                <p class="text-[10px] font-bold uppercase tracking-wider text-brand-700 mt-2 mb-1 first:mt-0 px-1">{{ $program->college }}</p>
                            @endif
                            <label class="flex items-center gap-2.5 px-2 py-1.5 rounded-lg hover:bg-white cursor-pointer transition group">
                                <input type="checkbox" name="program_ids[]" value="{{ $program->id }}"
                                    class="w-4 h-4 rounded border-dark-300 text-brand-600 focus:ring-brand-500 flex-shrink-0"
                                    {{ $election->programs->contains('id', $program->id) ? 'checked' : '' }}>
                                <span class="text-sm text-dark-700 group-hover:text-dark-900 font-medium">{{ $program->abbreviation }}</span>
                                <span class="text-xs text-dark-400 truncate">{{ $program->name }}</span>
                            </label>
                        @endforeach
                    </div>
                    <p class="text-xs text-dark-400 mt-2 px-1">💡 No selection = election is open to <strong>all programs</strong></p>
                </div>
                <div class="bg-dark-50 px-6 py-4 flex gap-3 border-t border-dark-100 flex-shrink-0">
                    <button type="button" @click="showProgramModal = false" class="flex-1 bg-white border-2 border-dark-200 py-3 rounded-2xl font-semibold text-sm text-dark-600 hover:bg-dark-50 transition">Cancel</button>
                    <button type="submit" class="flex-1 bg-gradient-to-r from-blue-600 to-blue-700 text-white py-3 rounded-2xl font-bold text-sm hover:from-blue-700 hover:to-blue-800 transition-all shadow-md shadow-blue-600/20">Save Programs</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
