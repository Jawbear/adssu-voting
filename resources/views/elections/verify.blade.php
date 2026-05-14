@extends('layouts.app')
@section('title', 'Verify Voting Receipt - ADSSU')

@section('content')
<div class="max-w-xl mx-auto py-10 fade-up">
    <div class="bg-white rounded-2xl border border-dark-200/60 shadow-glass overflow-hidden">
        
        <div class="bg-brand-900 px-6 py-6 text-center border-b-4 border-brand-500">
            <img src="/images/addsu.webp" alt="ADSSU Logo" class="w-16 h-16 mx-auto mb-3">
            <h2 class="font-bold text-white text-xl">Voting Verification</h2>
            <p class="text-brand-200 text-sm mt-1">Official ADSSU Election Record</p>
        </div>

        <div class="p-8">
            <div class="flex items-center justify-center gap-3 text-green-600 mb-8 bg-green-50 py-3 rounded-lg border border-green-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="font-bold text-lg">Valid Voting Record Found</span>
            </div>

            <div class="space-y-5">
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center border-b border-gray-100 pb-4">
                    <span class="text-sm text-gray-500 font-semibold uppercase">Voter Name</span>
                    <span class="font-bold text-gray-900 text-lg">{{ $user->full_name }}</span>
                </div>
                
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center border-b border-gray-100 pb-4">
                    <span class="text-sm text-gray-500 font-semibold uppercase">Student ID</span>
                    <span class="font-medium text-gray-800">{{ $user->id_number }}</span>
                </div>

                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center border-b border-gray-100 pb-4">
                    <span class="text-sm text-gray-500 font-semibold uppercase">Election Name</span>
                    <span class="font-medium text-gray-800 text-right">{{ $election->title }}</span>
                </div>

                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center border-b border-gray-100 pb-4">
                    <span class="text-sm text-gray-500 font-semibold uppercase">Date and Time</span>
                    <span class="font-medium text-gray-800">{{ $vote->created_at->format('F d, Y — h:i A') }}</span>
                </div>

                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center border-b border-gray-100 pb-4">
                    <span class="text-sm text-gray-500 font-semibold uppercase">Status</span>
                    <span class="font-bold text-brand-600 bg-brand-50 px-3 py-1 rounded-md">Vote Submitted</span>
                </div>

                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center pt-2">
                    <span class="text-sm text-gray-500 font-semibold uppercase">Reference Code</span>
                    <span class="font-mono font-bold text-gray-900 bg-gray-100 px-3 py-1 rounded">{{ $referenceCode }}</span>
                </div>
            </div>

            <div class="mt-10 text-center">
                <p class="text-xs text-gray-400 italic">This record does not contain the candidate choices to protect ballot secrecy.</p>
                <div class="mt-6">
                    <a href="{{ route('dashboard') }}" class="text-brand-600 font-medium hover:text-brand-700 hover:underline">
                        Return to Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
