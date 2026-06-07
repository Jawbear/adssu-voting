@extends('layouts.app')
@section('title', 'Election Management - ADSSU')

@section('content')
<div x-data="{ showModal: false, editing: false, editData: {}, editProgramIds: [], search: '' }">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-6 fade-up">
        <div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-white">Election Management</h2>
            <p class="text-white/60 text-sm mt-1">Create and manage election campaigns</p>
        </div>
        <button @click="showModal = true; editing = false; editData = {}; editProgramIds = []" class="bg-gradient-to-r from-brand-600 to-brand-700 text-white px-6 py-3 rounded-2xl font-bold text-sm hover:from-brand-700 hover:to-brand-800 transition-all shadow-lg shadow-brand-600/25 hover:shadow-brand-600/40 hover:-translate-y-0.5 active:translate-y-0 flex items-center gap-2 justify-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            New Election
        </button>
    </div>

    {{-- Search --}}
    <div class="mb-6 fade-up">
        <div class="relative max-w-md">
            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-dark-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" x-model="search" placeholder="Search elections by title..." class="w-full bg-white border-2 border-dark-200 rounded-2xl pl-11 pr-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 transition-all font-medium">
        </div>
    </div>

    {{-- Election Cards --}}
    @if($elections->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($elections as $idx => $election)
                <div x-show="search === '' || '{{ addslashes(strtolower($election->title)) }}'.includes(search.toLowerCase())" class="bg-white rounded-2xl border border-dark-200/60 shadow-glass overflow-hidden card-hover fade-up" style="animation-delay: {{ $idx * 0.1 }}s">
                    {{-- Card Header --}}
                    <div class="bg-gradient-to-r from-brand-700 to-brand-600 px-5 py-4 relative overflow-hidden">
                        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMjAiIGN5PSIyMCIgcj0iMSIgZmlsbD0icmdiYSgyNTUsMjU1LDI1NSwwLjA1KSIvPjwvc3ZnPg==')] "></div>
                        <div class="relative flex justify-between items-start gap-3">
                            <h3 class="text-white font-bold text-base leading-snug">{{ $election->title }}</h3>
                            @php $statusColors = ['active' => 'bg-emerald-400/20 text-emerald-100 border-emerald-400/30', 'pending' => 'bg-amber-400/20 text-amber-100 border-amber-400/30', 'closed' => 'bg-white/10 text-white/70 border-white/20']; @endphp
                            <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wider border flex-shrink-0 {{ $statusColors[$election->status] ?? $statusColors['closed'] }}">
                                {{ $election->status }}
                            </span>
                        </div>
                        {{-- Program badges --}}
                        @if($election->programs->count() > 0)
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

                    {{-- Card Body --}}
                    <div class="p-5">
                        <p class="text-dark-500 text-sm min-h-[44px] mb-4 leading-relaxed">{{ $election->description ?: 'No description provided' }}</p>

                        <div class="bg-brand-50/50 border border-brand-100 rounded-xl p-3.5 mb-5">
                            <div class="flex items-center gap-2 mb-1.5">
                                <span class="text-xs text-brand-600"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></span>
                                <span class="text-[10px] font-bold uppercase tracking-wider text-brand-700">Voting Period</span>
                            </div>
                            <p class="text-sm font-bold text-brand-800">{{ $election->start_date->format('M d, Y') }} — {{ $election->end_date->format('M d, Y') }}</p>
                        </div>

                        <div class="flex gap-2">
                            <a href="{{ route('elections.show', $election) }}" class="flex-1 bg-gradient-to-r from-brand-600 to-brand-700 text-white text-center py-2.5 rounded-xl font-bold text-sm hover:from-brand-700 hover:to-brand-800 transition-all btn-lift shadow-md shadow-brand-600/20">
                                Manage
                            </a>
                            <button @click="showModal = true; editing = true; editData = { id: {{ $election->id }}, title: '{{ addslashes($election->title) }}', description: '{{ addslashes($election->description) }}', start_date: '{{ $election->start_date->format('Y-m-d') }}', end_date: '{{ $election->end_date->format('Y-m-d') }}', status: '{{ $election->status }}' }; editProgramIds = [{{ $election->programs->pluck('id')->implode(',') }}]"
                                class="bg-dark-100 hover:bg-dark-200 text-dark-600 px-3.5 py-2.5 rounded-xl text-sm transition-all btn-lift" title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </button>
                            <form action="{{ route('elections.destroy', $election) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this election? This cannot be undone.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="bg-red-50 hover:bg-red-100 text-red-600 px-3.5 py-2.5 rounded-xl text-sm transition-all btn-lift" title="Delete"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-3xl border border-dark-200/60 shadow-glass text-center py-20 px-8 fade-up">
            <div class="w-20 h-20 bg-brand-50 rounded-2xl flex items-center justify-center mx-auto mb-5"><svg class="w-10 h-10 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg></div>
            <h3 class="text-xl font-extrabold text-dark-900 mb-2">No Elections Yet</h3>
            <p class="text-dark-400 mb-6 max-w-sm mx-auto">Create your first election to start managing candidates and collecting votes.</p>
            <button @click="showModal = true; editing = false; editData = {}; editProgramIds = []" class="bg-gradient-to-r from-gold-500 to-gold-600 text-dark-900 px-8 py-3.5 rounded-2xl font-bold text-sm hover:from-gold-600 hover:to-gold-700 transition-all shadow-lg shadow-gold-500/25 hover:-translate-y-0.5 active:translate-y-0">
                + Create First Election
            </button>
        </div>
    @endif

    {{-- Modal --}}
    <div x-show="showModal" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-dark-900/60 backdrop-blur-sm">
        <div @click.away="showModal = false" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95 translate-y-4" x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            class="bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden border border-dark-200/50 max-h-[90vh] flex flex-col">
            <div class="bg-gradient-to-r from-brand-700 to-brand-600 px-6 py-5 flex justify-between items-center flex-shrink-0">
                <h3 class="text-white font-bold text-lg" x-text="editing ? 'Edit Election' : 'New Election'"></h3>
                <button @click="showModal = false" class="text-white/60 hover:text-white transition w-8 h-8 rounded-lg hover:bg-white/10 flex items-center justify-center">&times;</button>
            </div>
            <form :action="editing ? '/elections/' + editData.id : '{{ route('elections.store') }}'" method="POST" class="flex flex-col overflow-hidden flex-1">
                @csrf
                <template x-if="editing"><input type="hidden" name="_method" value="PUT"></template>
                <div class="p-6 space-y-4 overflow-y-auto flex-1">
                    <div>
                        <label class="block text-dark-700 font-semibold text-sm mb-2">Election Title</label>
                        <input type="text" name="title" required x-bind:value="editData.title || ''" placeholder="e.g., Student Council Election 2026"
                            class="w-full bg-dark-50 border-2 border-dark-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 transition-all font-medium">
                    </div>
                    <div>
                        <label class="block text-dark-700 font-semibold text-sm mb-2">Description</label>
                        <textarea name="description" rows="3" x-text="editData.description || ''" placeholder="Describe the election..."
                            class="w-full bg-dark-50 border-2 border-dark-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 transition-all font-medium resize-none"></textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-dark-700 font-semibold text-sm mb-2">Start Date</label>
                            <input type="date" name="start_date" required x-bind:value="editData.start_date || ''"
                                class="w-full bg-dark-50 border-2 border-dark-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 transition-all font-medium">
                        </div>
                        <div>
                            <label class="block text-dark-700 font-semibold text-sm mb-2">End Date</label>
                            <input type="date" name="end_date" required x-bind:value="editData.end_date || ''"
                                class="w-full bg-dark-50 border-2 border-dark-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 transition-all font-medium">
                        </div>
                    </div>
                    <div x-show="editing">
                        <label class="block text-dark-700 font-semibold text-sm mb-2">Status</label>
                        <select name="status" x-model="editData.status"
                            class="w-full bg-dark-50 border-2 border-dark-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 transition-all font-medium">
                            <option value="pending">Pending</option>
                            <option value="active">Active</option>
                            <option value="closed">Closed</option>
                        </select>
                    </div>

                    {{-- Program Restriction --}}
                    <div>
                        <label class="block text-dark-700 font-semibold text-sm mb-2">
                            Eligible Programs
                            <span class="text-dark-400 font-normal text-xs ml-1">(leave empty for all programs)</span>
                        </label>
                        <div class="bg-dark-50 border-2 border-dark-200 rounded-2xl p-3 max-h-48 overflow-y-auto space-y-1">
                            @php $currentCollege = ''; @endphp
                            @foreach($programs as $program)
                                @if($currentCollege !== $program->college)
                                    @php $currentCollege = $program->college; @endphp
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-brand-700 mt-2 mb-1 first:mt-0 px-1">{{ $program->college }}</p>
                                @endif
                                <label class="flex items-center gap-2.5 px-2 py-1.5 rounded-lg hover:bg-white cursor-pointer transition group">
                                    <input type="checkbox" name="program_ids[]" value="{{ $program->id }}"
                                        class="w-4 h-4 rounded border-dark-300 text-brand-600 focus:ring-brand-500 flex-shrink-0"
                                        :checked="editProgramIds.includes({{ $program->id }})">
                                    <span class="text-sm text-dark-700 group-hover:text-dark-900 font-medium">{{ $program->abbreviation }}</span>
                                    <span class="text-xs text-dark-400 truncate">{{ $program->name }}</span>
                                </label>
                            @endforeach
                        </div>
                        <p class="text-xs text-dark-400 mt-1.5 px-1">💡 No selection = election is open to <strong>all programs</strong></p>
                    </div>
                </div>
                <div class="bg-dark-50 px-6 py-4 flex gap-3 border-t border-dark-100 flex-shrink-0">
                    <button type="button" @click="showModal = false" class="flex-1 bg-white border-2 border-dark-200 py-3 rounded-2xl font-semibold text-sm text-dark-600 hover:bg-dark-50 transition-all">Cancel</button>
                    <button type="submit" class="flex-1 bg-gradient-to-r from-brand-600 to-brand-700 text-white py-3 rounded-2xl font-bold text-sm hover:from-brand-700 hover:to-brand-800 transition-all shadow-md shadow-brand-600/20">Save Election</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
