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

{{-- ═══════════ PRINT-ONLY HEADER (hidden on screen) ═══════════ --}}
<div class="print-header">
    <img src="/images/addsu.webp" alt="ADSSU Logo" class="print-logo">
    <div class="print-header-text">
        <p class="print-republic">Republic of the Philippines</p>
        <h1 class="print-university">AGUSAN DEL SUR STATE UNIVERSITY</h1>
        <p class="print-address">San Jose, Prosperidad, Agusan del Sur</p>
    </div>
    <div class="print-divider"></div>
    <h2 class="print-title">OFFICIAL ELECTION RESULTS</h2>
    <h3 class="print-election-name">{{ $election->title }}</h3>
    @if($election->description)
        <p class="print-description">{{ $election->description }}</p>
    @endif
    <p class="print-period">Voting Period: {{ $election->start_date->format('F d, Y') }} — {{ $election->end_date->format('F d, Y') }}</p>
    @if($election->programs && $election->programs->count() > 0)
        <p class="print-programs">Eligible Programs: {{ $election->programs->pluck('abbreviation')->join(', ') }}</p>
    @else
        <p class="print-programs">Eligible Programs: All Programs</p>
    @endif
</div>

{{-- ═══════════ PRINT-ONLY STATS TABLE ═══════════ --}}
<div class="print-stats-table">
    <table>
        <tr>
            <td><strong>Total Votes Cast:</strong> {{ $stats['total_voters'] }}</td>
            <td><strong>Eligible Voters:</strong> {{ $stats['eligible_voters'] }}</td>
            <td><strong>Voter Turnout:</strong> {{ $stats['turnout'] }}%</td>
        </tr>
    </table>
</div>

{{-- ═══════════ SCREEN: Title Card ═══════════ --}}
<div class="bg-white rounded-2xl border border-dark-200/60 shadow-glass overflow-hidden mb-6 fade-up no-print">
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

{{-- ═══════════ SCREEN: Stats Cards ═══════════ --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8 no-print">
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

{{-- ═══════════ Results by Position (Screen + Print) ═══════════ --}}
@php $posIdx = 0; @endphp
@foreach($grouped as $positionTitle => $candidates)
    @php
        $maxVotes = collect($candidates)->max('vote_count') ?: 1;
        $posIdx++;
    @endphp

    {{-- SCREEN VERSION --}}
    <div class="bg-white rounded-2xl border border-dark-200/60 shadow-glass overflow-hidden mb-5 fade-up no-print" style="animation-delay: {{ $posIdx * 0.15 }}s">
        <div class="bg-gradient-to-r from-dark-800 to-dark-700 px-5 py-3.5 flex items-center gap-3">
            <div class="w-8 h-8 bg-white/10 rounded-lg flex items-center justify-center"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg></div>
            <h3 class="text-white font-bold text-sm">{{ $positionTitle }}</h3>
            <span class="ml-auto bg-white/10 text-white/80 px-3 py-1 rounded-lg text-[10px] font-bold tracking-wide">{{ $candidates[0]->pos_total }} total votes</span>
        </div>
        <div class="p-5 space-y-4">
            @foreach($candidates as $idx => $c)
                <div class="flex items-center gap-4 {{ $idx === 0 ? 'bg-brand-50/60 border border-brand-100 rounded-2xl p-4' : 'px-4 py-2' }}">
                    <div class="flex-shrink-0 w-10 text-center">
                        @if($idx === 0)
                            <span class="text-2xl text-gold-500"><svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg></span>
                        @else
                            <span class="text-lg font-bold text-dark-400">{{ $idx + 1 }}</span>
                        @endif
                    </div>
                    <div class="w-11 h-11 rounded-xl flex items-center justify-center text-white font-bold text-sm shadow-md flex-shrink-0
                        {{ $idx === 0 ? 'bg-gradient-to-br from-gold-400 to-gold-600' : 'bg-gradient-to-br from-dark-300 to-dark-400' }}">
                        {{ strtoupper(substr($c->candidate_name, 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="font-bold text-dark-900 text-sm truncate {{ $idx === 0 ? 'text-base' : '' }}">{{ $c->candidate_name }}</span>
                            @if($idx === 0)
                                <span class="bg-gradient-to-r from-gold-400 to-gold-500 text-dark-900 px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase tracking-wide shadow-sm flex-shrink-0">Winner</span>
                            @endif
                        </div>
                        <p class="text-dark-400 text-xs mb-2">{{ $c->party ?: 'Independent' }}</p>
                        <div class="w-full bg-dark-100 rounded-full h-2.5 overflow-hidden">
                            <div class="h-full rounded-full progress-bar {{ $idx === 0 ? 'bg-gradient-to-r from-brand-500 to-brand-400' : 'bg-dark-300' }}"
                                style="width: {{ $maxVotes > 0 ? round(($c->vote_count / $maxVotes) * 100) : 0 }}%"></div>
                        </div>
                    </div>
                    <div class="flex-shrink-0 text-right">
                        <span class="inline-block px-3.5 py-1.5 rounded-xl font-extrabold text-sm
                            {{ $idx === 0 ? 'bg-gradient-to-r from-brand-600 to-brand-700 text-white shadow-md shadow-brand-600/20' : 'bg-dark-100 text-dark-600' }}">
                            {{ $c->vote_count }} <span class="font-medium opacity-70">({{ $c->vote_pct }}%)</span>
                        </span>
                        @if($idx === 0 && $c->margin > 0)
                            <div class="text-[10px] font-bold text-brand-600 mt-1">Won by {{ $c->margin }} vote{{ $c->margin !== 1 ? 's' : '' }}</div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- PRINT VERSION — Clean formal table --}}
    <div class="print-position-block">
        <h4 class="print-position-title">{{ $positionTitle }} <span style="font-weight:400;font-size:8pt;">— {{ $candidates[0]->pos_total }} total votes</span></h4>
        <table class="print-results-table">
            <thead>
                <tr>
                    <th style="width: 50px;">Rank</th>
                    <th>Candidate Name</th>
                    <th>Party / Affiliation</th>
                    <th style="width: 80px;">Votes</th>
                    <th style="width: 60px;">%</th>
                    <th style="width: 80px;">Remarks</th>
                </tr>
            </thead>
            <tbody>
                @foreach($candidates as $idx => $c)
                    <tr class="{{ $idx === 0 ? 'print-winner-row' : '' }}">
                        <td style="text-align: center;">{{ $idx + 1 }}</td>
                        <td><strong>{{ $c->candidate_name }}</strong></td>
                        <td>{{ $c->party ?: 'Independent' }}</td>
                        <td style="text-align: center; font-weight: 700;">{{ $c->vote_count }}</td>
                        <td style="text-align: center;">{{ $c->vote_pct }}%</td>
                        <td style="text-align: center;">{{ $idx === 0 ? 'WINNER' : '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endforeach

{{-- ═══════════ PRINT-ONLY FOOTER / SIGNATURES ═══════════ --}}
<div class="print-footer-section">
    <p class="print-certified">Certified Correct:</p>
    <div class="print-signatures">
        <div class="print-sig-block">
            <div class="print-sig-line"></div>
            <p class="print-sig-name">Election Committee Chairperson</p>
        </div>
        <div class="print-sig-block">
            <div class="print-sig-line"></div>
            <p class="print-sig-name">ADSSU SSC Adviser</p>
        </div>
    </div>
    <p class="print-date-generated">Date Generated: {{ now()->format('F d, Y — h:i A') }}</p>
    <p class="print-system-note">This report was generated by the ADSSU Online Voting System.</p>
</div>

@endsection

@section('scripts')
<style>
    @media print {
        /* === Print typography === */
        * {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        body {
            font-family: 'Times New Roman', 'Georgia', serif !important;
            font-size: 9pt !important;
            color: #000 !important;
            line-height: 1.2 !important;
        }

        /* ── HEADER (compact) ── */
        .print-header {
            text-align: center;
            padding: 0;
            margin-bottom: 4px;
        }

        .print-logo {
            width: 50px;
            height: 50px;
            object-fit: contain;
            margin: 0 auto 2px auto;
            display: block !important;
        }

        .print-republic {
            font-size: 8pt;
            font-style: italic;
            margin: 0;
            color: #333;
        }

        .print-university {
            font-size: 12pt;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 1px 0;
            color: #000;
        }

        .print-address {
            font-size: 8pt;
            color: #444;
            margin: 0;
        }

        .print-divider {
            border-top: 2px solid #047857;
            border-bottom: 1px solid #047857;
            height: 3px;
            margin: 4px auto;
            width: 100%;
        }

        .print-title {
            font-size: 11pt;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin: 4px 0 2px 0;
            color: #000;
        }

        .print-election-name {
            font-size: 10pt;
            font-weight: 600;
            margin: 1px 0;
            color: #222;
        }

        .print-description {
            font-size: 8pt;
            font-style: italic;
            color: #555;
            margin: 1px 0;
        }

        .print-period {
            font-size: 8pt;
            color: #333;
            margin: 2px 0 0 0;
        }

        .print-programs {
            font-size: 8pt;
            color: #555;
            margin: 1px 0 0 0;
        }

        /* ── STATS TABLE (compact) ── */
        .print-stats-table {
            margin: 6px 0;
        }

        .print-stats-table table {
            width: 100%;
            border: 1px solid #999;
            border-collapse: collapse;
        }

        .print-stats-table td {
            padding: 3px 8px;
            text-align: center;
            font-size: 8.5pt;
            border: 1px solid #999;
        }

        /* ── POSITION BLOCKS (compact) ── */
        .print-position-block {
            margin-bottom: 6px;
            page-break-inside: avoid;
        }

        .print-position-title {
            font-size: 9pt;
            font-weight: 700;
            text-transform: uppercase;
            background: #047857 !important;
            color: white !important;
            padding: 3px 8px;
            margin: 0;
            letter-spacing: 0.5px;
        }

        .print-results-table {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
        }

        .print-results-table th {
            background: #f3f4f6 !important;
            font-size: 7.5pt;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 2px 6px;
            border: 1px solid #999;
            text-align: left;
            color: #333;
        }

        .print-results-table td {
            padding: 2px 6px;
            border: 1px solid #ccc;
            font-size: 8.5pt;
            color: #222;
        }

        .print-winner-row td {
            background: #ecfdf5 !important;
            font-weight: 600;
        }

        /* ── FOOTER / SIGNATURES (compact) ── */
        .print-footer-section {
            margin-top: 16px;
            page-break-inside: avoid;
        }

        .print-certified {
            font-size: 9pt;
            font-style: italic;
            margin-bottom: 20px;
            color: #333;
        }

        .print-signatures {
            justify-content: space-around;
            gap: 40px;
            margin-bottom: 10px;
        }

        .print-sig-block {
            text-align: center;
            flex: 1;
        }

        .print-sig-line {
            border-bottom: 1px solid #000;
            width: 180px;
            margin: 0 auto 3px auto;
        }

        .print-sig-name {
            font-size: 8pt;
            font-weight: 600;
            color: #333;
            margin: 0;
        }

        .print-date-generated {
            font-size: 7pt;
            color: #888;
            text-align: center;
            margin-top: 10px;
        }

        .print-system-note {
            font-size: 6.5pt;
            color: #aaa;
            text-align: center;
            font-style: italic;
            margin-top: 1px;
        }
    }
</style>
@endsection


