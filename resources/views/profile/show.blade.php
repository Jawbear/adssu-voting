@extends('layouts.app')
@section('title', 'My Profile - ADSSU')

@section('content')
<div class="max-w-2xl mx-auto fade-up">
    <div class="mb-8">
        <h2 class="text-2xl sm:text-3xl font-extrabold text-white">My Profile</h2>
        <p class="text-white/60 text-sm mt-1">Manage your account information</p>
    </div>

    {{-- Profile Card --}}
    <div class="bg-white/95 backdrop-blur-xl rounded-3xl shadow-2xl overflow-hidden border border-white/50">
        {{-- Header --}}
        <div class="bg-gradient-to-r from-brand-700 to-brand-600 px-6 py-6 text-center relative overflow-hidden">
            <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMjAiIGN5PSIyMCIgcj0iMSIgZmlsbD0icmdiYSgyNTUsMjU1LDI1NSwwLjA1KSIvPjwvc3ZnPg==')]"></div>
            <div class="relative">
                @if($user->avatar)
                    <img src="{{ $user->avatar }}" alt="{{ $user->full_name }}" class="w-20 h-20 rounded-full border-4 border-gold-400/50 shadow-xl mx-auto mb-3 object-cover">
                @else
                    <div class="w-20 h-20 rounded-full bg-gradient-to-br from-brand-400 to-brand-600 border-4 border-gold-400/50 shadow-xl mx-auto mb-3 flex items-center justify-center text-white text-2xl font-bold">
                        {{ strtoupper(substr($user->full_name, 0, 1)) }}
                    </div>
                @endif
                <h3 class="text-white font-bold text-lg">{{ $user->full_name }}</h3>
                <p class="text-brand-200 text-xs mt-0.5">{{ $user->email }}</p>
                <div class="flex items-center justify-center gap-2 mt-2">
                    @php $roleColors = ['super_admin' => 'bg-purple-400/20 text-purple-200 border-purple-400/30', 'admin' => 'bg-gold-400/20 text-gold-200 border-gold-400/30', 'voter' => 'bg-brand-400/20 text-brand-200 border-brand-400/30']; @endphp
                    <span class="px-3 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wider border {{ $roleColors[$user->role] ?? '' }}">{{ str_replace('_', ' ', $user->role) }}</span>
                    @if($user->program)
                        <span class="bg-white/15 text-white/90 px-3 py-1 rounded-lg text-[10px] font-bold tracking-wide border border-white/10">{{ $user->program->abbreviation }}</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Form --}}
        <form action="{{ route('profile.update') }}" method="POST" class="p-6 sm:p-8">
            @csrf
            @method('PUT')

            @if($errors->any())
                <div class="bg-red-50 text-red-700 rounded-2xl px-4 py-3 mb-6 text-sm font-semibold flex items-center gap-2 border border-red-100">
                    <span class="w-6 h-6 bg-red-100 rounded-full flex items-center justify-center text-xs flex-shrink-0">!</span>
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="space-y-5">
                {{-- Full Name --}}
                <div>
                    <label class="block text-gray-700 font-semibold text-sm mb-2">Full Name</label>
                    <input type="text" name="full_name" value="{{ old('full_name', $user->full_name) }}" required
                        class="w-full bg-gray-50 border-2 border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 transition-all font-medium">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    {{-- Student ID --}}
                    <div>
                        <label class="block text-gray-700 font-semibold text-sm mb-2">Student ID</label>
                        <input type="text" name="student_id" value="{{ old('student_id', $user->student_id) }}" placeholder="M-2024-00123"
                            class="w-full bg-gray-50 border-2 border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 transition-all font-medium">
                    </div>

                    {{-- Email (read-only) --}}
                    <div>
                        <label class="block text-gray-700 font-semibold text-sm mb-2">Email</label>
                        <input type="email" value="{{ $user->email }}" disabled
                            class="w-full bg-gray-100 border-2 border-gray-200 rounded-2xl px-4 py-3 text-sm text-gray-400 font-medium cursor-not-allowed">
                    </div>
                </div>

                {{-- Program --}}
                <div>
                    <label class="block text-gray-700 font-semibold text-sm mb-2">
                        Program / Course
                    </label>
                    @if($programLocked)
                        {{-- Locked: program already set --}}
                        <input type="text"
                            value="{{ $user->program->abbreviation . ' — ' . $user->program->name }}"
                            disabled
                            class="w-full bg-gray-100 border-2 border-gray-200 rounded-2xl px-4 py-3 text-sm text-gray-500 font-medium cursor-not-allowed">
                        <p class="text-xs mt-1.5 flex items-center gap-1 text-gray-400">
                            🔒 Program is locked. Contact the election administrator to change it.
                        </p>
                    @else
                        {{-- Editable: first-time selection or admin --}}
                        @if(auth()->user()->isVoter())
                            <div class="bg-amber-50 border border-amber-200 rounded-xl px-3 py-2 mb-2">
                                <p class="text-amber-700 text-xs font-semibold">⚠️ You can only set your program <strong>once</strong>. Choose carefully — you won't be able to change it later.</p>
                            </div>
                        @endif
                        <select name="program_id"
                            class="w-full bg-gray-50 border-2 border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 transition-all font-medium">
                            <option value="">— Select your program —</option>
                            @php $currentCollege = ''; @endphp
                            @foreach($programs as $program)
                                @if($currentCollege !== $program->college)
                                    @if($currentCollege !== '') </optgroup> @endif
                                    @php $currentCollege = $program->college; @endphp
                                    <optgroup label="{{ $program->college }}">
                                @endif
                                <option value="{{ $program->id }}" {{ old('program_id', $user->program_id) == $program->id ? 'selected' : '' }}>
                                    {{ $program->abbreviation }} — {{ $program->name }}
                                </option>
                            @endforeach
                            @if($currentCollege !== '') </optgroup> @endif
                        </select>
                    @endif
                </div>

                {{-- Divider --}}
                <div class="border-t border-gray-200 pt-5 mt-2">
                    <p class="text-gray-700 font-semibold text-sm mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        Change Password <span class="text-gray-400 font-normal text-xs">(optional)</span>
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-gray-600 text-xs font-semibold mb-1.5">Current Password</label>
                            <input type="password" name="current_password" placeholder="••••••"
                                class="w-full bg-gray-50 border-2 border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 transition-all font-medium">
                        </div>
                        <div>
                            <label class="block text-gray-600 text-xs font-semibold mb-1.5">New Password</label>
                            <input type="password" name="new_password" placeholder="Min 8 chars"
                                class="w-full bg-gray-50 border-2 border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 transition-all font-medium">
                        </div>
                        <div>
                            <label class="block text-gray-600 text-xs font-semibold mb-1.5">Confirm Password</label>
                            <input type="password" name="new_password_confirmation" placeholder="Repeat"
                                class="w-full bg-gray-50 border-2 border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 transition-all font-medium">
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-6">
                <button type="submit" class="w-full bg-gradient-to-r from-brand-600 to-brand-700 text-white py-3.5 rounded-2xl font-bold text-sm hover:from-brand-700 hover:to-brand-800 transition-all shadow-lg shadow-brand-600/25 hover:-translate-y-0.5 active:translate-y-0">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
