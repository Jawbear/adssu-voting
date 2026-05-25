@extends('layouts.app')

@section('title', 'Audit Logs — ADSSU Voting')

@section('content')
<div class="fade-up">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight flex items-center gap-3">
                <span class="w-10 h-10 bg-gradient-to-br from-brand-400 to-brand-600 rounded-xl flex items-center justify-center shadow-lg">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </span>
                Audit Logs
            </h1>
            <p class="text-white/50 text-sm mt-1">Track all system activity and changes</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="bg-white/10 backdrop-blur-sm text-white px-4 py-2 rounded-xl text-sm font-semibold border border-white/10">
                <svg class="w-4 h-4 inline -mt-0.5 mr-1 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                {{ number_format($totalLogs) }} total entries
            </span>
        </div>
    </div>

    {{-- Filters Card --}}
    <div class="bg-white/10 backdrop-blur-md rounded-2xl border border-white/10 p-4 sm:p-5 mb-6 fade-up-delay-1">
        <form method="GET" action="{{ route('audit-logs.index') }}" class="flex flex-col lg:flex-row gap-3">
            {{-- Search --}}
            <div class="flex-1 relative">
                <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by user, action, or description..." class="w-full pl-10 pr-4 py-2.5 bg-white/10 border border-white/15 rounded-xl text-white text-sm placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-brand-400/50 focus:border-brand-400/50 transition">
            </div>
            {{-- Category Filter --}}
            <div class="relative">
                <select name="category" class="appearance-none bg-white/10 border border-white/15 rounded-xl text-white text-sm pl-4 pr-10 py-2.5 focus:outline-none focus:ring-2 focus:ring-brand-400/50 transition min-w-[160px]">
                    <option value="" class="bg-dark-800">All Categories</option>
                    <option value="election" {{ request('category') === 'election' ? 'selected' : '' }} class="bg-dark-800">Elections</option>
                    <option value="vote" {{ request('category') === 'vote' ? 'selected' : '' }} class="bg-dark-800">Votes</option>
                    <option value="user" {{ request('category') === 'user' ? 'selected' : '' }} class="bg-dark-800">Users</option>
                    <option value="auth" {{ request('category') === 'auth' ? 'selected' : '' }} class="bg-dark-800">Authentication</option>
                </select>
                <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-white/40 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </div>
            {{-- Date From --}}
            <input type="date" name="from" value="{{ request('from') }}" class="bg-white/10 border border-white/15 rounded-xl text-white text-sm px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-brand-400/50 transition" title="From date">
            {{-- Date To --}}
            <input type="date" name="to" value="{{ request('to') }}" class="bg-white/10 border border-white/15 rounded-xl text-white text-sm px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-brand-400/50 transition" title="To date">
            {{-- Buttons --}}
            <div class="flex gap-2">
                <button type="submit" class="bg-brand-600 hover:bg-brand-500 text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition btn-lift flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                    Filter
                </button>
                @if(request()->hasAny(['search', 'category', 'from', 'to']))
                    <a href="{{ route('audit-logs.index') }}" class="bg-white/10 hover:bg-white/20 text-white px-4 py-2.5 rounded-xl text-sm font-semibold transition border border-white/10 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        Clear
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Logs Table --}}
    <div class="bg-white/10 backdrop-blur-md rounded-2xl border border-white/10 overflow-hidden fade-up-delay-2">
        @if($logs->isEmpty())
            {{-- Empty State --}}
            <div class="flex flex-col items-center justify-center py-20 px-6">
                <div class="w-20 h-20 rounded-2xl bg-white/5 flex items-center justify-center mb-5">
                    <svg class="w-10 h-10 text-white/20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <h3 class="text-white/60 text-lg font-semibold mb-1">No audit logs found</h3>
                <p class="text-white/30 text-sm">
                    @if(request()->hasAny(['search', 'category', 'from', 'to']))
                        Try adjusting your search or filters
                    @else
                        System activity will appear here as actions are performed
                    @endif
                </p>
            </div>
        @else
            {{-- Desktop Table --}}
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-white/10 bg-white/5">
                            <th class="text-left px-5 py-3.5 text-white/50 font-semibold text-xs uppercase tracking-wider">Timestamp</th>
                            <th class="text-left px-5 py-3.5 text-white/50 font-semibold text-xs uppercase tracking-wider">User</th>
                            <th class="text-left px-5 py-3.5 text-white/50 font-semibold text-xs uppercase tracking-wider">Action</th>
                            <th class="text-left px-5 py-3.5 text-white/50 font-semibold text-xs uppercase tracking-wider">Description</th>
                            <th class="text-left px-5 py-3.5 text-white/50 font-semibold text-xs uppercase tracking-wider">IP Address</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @foreach($logs as $log)
                            <tr class="hover:bg-white/5 transition-colors duration-150">
                                <td class="px-5 py-3.5 text-white/60 whitespace-nowrap">
                                    <div class="text-white/80 font-medium text-xs">{{ $log->created_at->format('M d, Y') }}</div>
                                    <div class="text-white/40 text-[11px]">{{ $log->created_at->format('h:i:s A') }}</div>
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    @if($log->user)
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-brand-400 to-brand-600 flex items-center justify-center text-white text-xs font-bold shadow-sm">
                                                {{ strtoupper(substr($log->user->full_name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="text-white font-medium text-sm">{{ $log->user->full_name }}</div>
                                                <div class="text-white/40 text-[11px]">{{ ucwords(str_replace('_', ' ', $log->user->role)) }}</div>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-white/30 italic text-xs">System</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    @php
                                        $actionParts = explode('.', $log->action);
                                        $actionCategory = $actionParts[0] ?? '';
                                        $actionVerb = $actionParts[1] ?? $log->action;
                                        $badgeClasses = match($actionCategory) {
                                            'election' => 'bg-emerald-500/15 text-emerald-400 border-emerald-500/20',
                                            'vote' => 'bg-purple-500/15 text-purple-400 border-purple-500/20',
                                            'user' => 'bg-blue-500/15 text-blue-400 border-blue-500/20',
                                            'auth' => 'bg-amber-500/15 text-amber-400 border-amber-500/20',
                                            default => 'bg-white/10 text-white/60 border-white/15',
                                        };
                                    @endphp
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold border {{ $badgeClasses }}">
                                        @switch($actionCategory)
                                            @case('election')
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                                @break
                                            @case('vote')
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                @break
                                            @case('user')
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                                @break
                                            @case('auth')
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                                                @break
                                            @default
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        @endswitch
                                        {{ $actionCategory }}.{{ $actionVerb }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-white/70 max-w-xs truncate">{{ $log->description }}</td>
                                <td class="px-5 py-3.5 text-white/40 text-xs font-mono">{{ $log->ip_address ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards --}}
            <div class="md:hidden divide-y divide-white/5">
                @foreach($logs as $log)
                    <div class="p-4 hover:bg-white/5 transition-colors">
                        <div class="flex items-start justify-between gap-3 mb-2">
                            <div class="flex items-center gap-2">
                                @if($log->user)
                                    <div class="w-7 h-7 rounded-lg bg-gradient-to-br from-brand-400 to-brand-600 flex items-center justify-center text-white text-[10px] font-bold">
                                        {{ strtoupper(substr($log->user->full_name, 0, 1)) }}
                                    </div>
                                    <span class="text-white text-sm font-medium">{{ $log->user->full_name }}</span>
                                @else
                                    <span class="text-white/30 text-sm italic">System</span>
                                @endif
                            </div>
                            <span class="text-white/40 text-[11px] whitespace-nowrap">{{ $log->created_at->format('M d, h:i A') }}</span>
                        </div>
                        @php
                            $actionParts = explode('.', $log->action);
                            $actionCategory = $actionParts[0] ?? '';
                            $actionVerb = $actionParts[1] ?? $log->action;
                            $badgeClasses = match($actionCategory) {
                                'election' => 'bg-emerald-500/15 text-emerald-400 border-emerald-500/20',
                                'vote' => 'bg-purple-500/15 text-purple-400 border-purple-500/20',
                                'user' => 'bg-blue-500/15 text-blue-400 border-blue-500/20',
                                'auth' => 'bg-amber-500/15 text-amber-400 border-amber-500/20',
                                default => 'bg-white/10 text-white/60 border-white/15',
                            };
                        @endphp
                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold border {{ $badgeClasses }} mb-1.5">{{ $log->action }}</span>
                        <p class="text-white/60 text-sm">{{ $log->description }}</p>
                        @if($log->ip_address)
                            <p class="text-white/30 text-[11px] font-mono mt-1">IP: {{ $log->ip_address }}</p>
                        @endif
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            @if($logs->hasPages())
                <div class="px-5 py-4 border-t border-white/10">
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
                        <p class="text-white/40 text-sm">
                            Showing {{ $logs->firstItem() }}–{{ $logs->lastItem() }} of {{ $logs->total() }} entries
                        </p>
                        <div class="flex items-center gap-1">
                            {{-- Previous --}}
                            @if($logs->onFirstPage())
                                <span class="px-3 py-1.5 rounded-lg text-white/20 text-sm cursor-not-allowed">← Prev</span>
                            @else
                                <a href="{{ $logs->previousPageUrl() }}" class="px-3 py-1.5 rounded-lg text-white/70 hover:text-white hover:bg-white/10 text-sm transition">← Prev</a>
                            @endif

                            {{-- Page Numbers --}}
                            @foreach($logs->getUrlRange(max(1, $logs->currentPage() - 2), min($logs->lastPage(), $logs->currentPage() + 2)) as $page => $url)
                                @if($page == $logs->currentPage())
                                    <span class="px-3 py-1.5 rounded-lg bg-brand-600 text-white text-sm font-semibold">{{ $page }}</span>
                                @else
                                    <a href="{{ $url }}" class="px-3 py-1.5 rounded-lg text-white/60 hover:text-white hover:bg-white/10 text-sm transition">{{ $page }}</a>
                                @endif
                            @endforeach

                            {{-- Next --}}
                            @if($logs->hasMorePages())
                                <a href="{{ $logs->nextPageUrl() }}" class="px-3 py-1.5 rounded-lg text-white/70 hover:text-white hover:bg-white/10 text-sm transition">Next →</a>
                            @else
                                <span class="px-3 py-1.5 rounded-lg text-white/20 text-sm cursor-not-allowed">Next →</span>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
