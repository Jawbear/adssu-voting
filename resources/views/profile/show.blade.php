@extends('layouts.app')
@section('title', 'My Profile - ADSSU')

@section('content')
<div class="max-w-2xl mx-auto fade-up" x-data="profilePage()">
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
                        Change Password
                    </p>
                    <button type="button" @click="showPasswordModal = true"
                        class="w-full bg-gray-50 border-2 border-gray-200 rounded-2xl px-4 py-3 text-sm font-semibold text-gray-600 hover:bg-gray-100 hover:border-gray-300 transition-all flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                        Change Password (requires OTP verification)
                    </button>
                </div>
            </div>

            <div class="pt-6">
                <button type="submit" class="w-full bg-gradient-to-r from-brand-600 to-brand-700 text-white py-3.5 rounded-2xl font-bold text-sm hover:from-brand-700 hover:to-brand-800 transition-all shadow-lg shadow-brand-600/25 hover:-translate-y-0.5 active:translate-y-0">
                    Save Changes
                </button>
            </div>
        </form>
    </div>

    {{-- ═══ PASSWORD CHANGE OTP MODAL ═══ --}}
    <template x-if="showPasswordModal">
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4" @keydown.escape.window="showPasswordModal = false; otpStep = 'password'">
            {{-- Backdrop --}}
            <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="showPasswordModal = false; otpStep = 'password'"></div>

            {{-- Modal --}}
            <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden border border-gray-100" @click.stop>
                {{-- Header --}}
                <div class="bg-gradient-to-r from-brand-700 to-brand-600 px-6 py-4 flex items-center justify-between">
                    <h3 class="text-white font-bold text-sm flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        <span x-text="otpStep === 'password' ? 'Change Password' : otpStep === 'otp' ? 'Verify Identity' : 'Success!'"></span>
                    </h3>
                    <button @click="showPasswordModal = false; otpStep = 'password'" class="text-white/60 hover:text-white transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                {{-- Step 1: Enter passwords --}}
                <div x-show="otpStep === 'password'" class="p-6">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-gray-700 text-xs font-semibold mb-1.5">Current Password</label>
                            <input type="password" x-model="currentPassword" placeholder="Enter current password"
                                class="w-full bg-gray-50 border-2 border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 transition-all font-medium">
                        </div>
                        <div>
                            <label class="block text-gray-700 text-xs font-semibold mb-1.5">New Password</label>
                            <input type="password" x-model="newPassword" placeholder="Min 8 characters"
                                class="w-full bg-gray-50 border-2 border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 transition-all font-medium">
                        </div>
                        <div>
                            <label class="block text-gray-700 text-xs font-semibold mb-1.5">Confirm Password</label>
                            <input type="password" x-model="confirmPassword" placeholder="Re-enter new password"
                                class="w-full bg-gray-50 border-2 border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 transition-all font-medium">
                        </div>
                    </div>
                    <p x-show="modalError" x-text="modalError" class="text-red-600 text-xs font-semibold mt-3 bg-red-50 px-3 py-2 rounded-lg"></p>
                    <button @click="requestPasswordOtp()" :disabled="otpLoading"
                        class="w-full mt-5 bg-gradient-to-r from-brand-600 to-brand-700 text-white py-3 rounded-xl font-bold text-sm hover:from-brand-700 hover:to-brand-800 transition-all shadow-lg shadow-brand-600/25 disabled:opacity-50">
                        <span x-show="!otpLoading">Send Verification Code →</span>
                        <span x-show="otpLoading" class="flex items-center justify-center gap-2">
                            <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                            Sending OTP...
                        </span>
                    </button>
                </div>

                {{-- Step 2: Enter OTP --}}
                <div x-show="otpStep === 'otp'" class="p-6">
                    <div class="bg-brand-50/50 border border-brand-100 rounded-xl px-4 py-3 text-center mb-5">
                        <p class="text-gray-600 text-xs font-medium mb-1">We sent a verification code to</p>
                        <p class="text-brand-700 font-bold text-sm">{{ $user->email }}</p>
                    </div>

                    <p class="text-gray-700 font-semibold text-xs text-center mb-3">Enter the 6-digit code</p>
                    <div class="flex justify-center gap-1.5 sm:gap-2 mb-4">
                        <template x-for="(_, i) in 6" :key="i">
                            <input type="text" maxlength="1" inputmode="numeric"
                                x-ref="otpInput"
                                class="w-10 sm:w-11 h-12 sm:h-13 text-center text-lg font-bold text-gray-900 bg-gray-50 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 transition-all"
                                @input="handleOtpInput($event, i)"
                                @keydown.backspace="handleOtpBackspace($event, i)"
                                @paste.prevent="handleOtpPaste($event)"
                                autocomplete="off">
                        </template>
                    </div>
                    <p x-show="modalError" x-text="modalError" class="text-red-600 text-xs font-semibold mt-2 mb-3 bg-red-50 px-3 py-2 rounded-lg text-center"></p>
                    <button @click="verifyPasswordOtp()" :disabled="otpCode.length < 6 || otpLoading"
                        class="w-full bg-gradient-to-r from-brand-600 to-brand-700 text-white py-3 rounded-xl font-bold text-sm hover:from-brand-700 hover:to-brand-800 transition-all shadow-lg shadow-brand-600/25 disabled:opacity-50">
                        <span x-show="!otpLoading">Verify & Change Password</span>
                        <span x-show="otpLoading" class="flex items-center justify-center gap-2">
                            <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                            Verifying...
                        </span>
                    </button>
                    <p class="text-center text-gray-400 text-[10px] mt-3">⏱ Code expires in 10 minutes</p>
                </div>

                {{-- Step 3: Success --}}
                <div x-show="otpStep === 'success'" class="p-6 text-center">
                    <div class="w-16 h-16 bg-brand-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <h4 class="text-gray-900 font-bold text-lg mb-1">Password Changed!</h4>
                    <p class="text-gray-500 text-sm mb-5">Your password has been updated successfully.</p>
                    <button @click="showPasswordModal = false; otpStep = 'password'"
                        class="bg-gradient-to-r from-brand-600 to-brand-700 text-white px-8 py-3 rounded-xl font-bold text-sm hover:from-brand-700 hover:to-brand-800 transition-all shadow-lg">
                        Done
                    </button>
                </div>
            </div>
        </div>
    </template>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('profilePage', () => ({
        showPasswordModal: false,
        otpStep: 'password', // 'password' → 'otp' → 'success'
        currentPassword: '',
        newPassword: '',
        confirmPassword: '',
        otpCode: '',
        otpLoading: false,
        modalError: '',

        handleOtpInput(e, index) {
            const val = e.target.value.replace(/[^0-9]/g, '');
            e.target.value = val;
            const inputs = this.$refs.otpInput;
            // Update OTP code
            let code = '';
            (Array.isArray(inputs) ? inputs : [inputs]).forEach(inp => code += inp.value);
            this.otpCode = code;
            // Auto-focus next
            if (val && index < 5) {
                const allInputs = Array.isArray(inputs) ? inputs : [inputs];
                if (allInputs[index + 1]) allInputs[index + 1].focus();
            }
        },

        handleOtpBackspace(e, index) {
            if (!e.target.value && index > 0) {
                const inputs = Array.isArray(this.$refs.otpInput) ? this.$refs.otpInput : [this.$refs.otpInput];
                inputs[index - 1].focus();
                inputs[index - 1].value = '';
                let code = '';
                inputs.forEach(inp => code += inp.value);
                this.otpCode = code;
            }
        },

        handleOtpPaste(e) {
            const paste = (e.clipboardData || window.clipboardData).getData('text').replace(/[^0-9]/g, '').slice(0, 6);
            const inputs = Array.isArray(this.$refs.otpInput) ? this.$refs.otpInput : [this.$refs.otpInput];
            paste.split('').forEach((ch, i) => { if (inputs[i]) inputs[i].value = ch; });
            let code = '';
            inputs.forEach(inp => code += inp.value);
            this.otpCode = code;
            if (inputs[Math.min(paste.length, 5)]) inputs[Math.min(paste.length, 5)].focus();
        },

        async requestPasswordOtp() {
            this.modalError = '';
            if (!this.newPassword || this.newPassword.length < 8) {
                this.modalError = 'New password must be at least 8 characters.';
                return;
            }
            if (this.newPassword !== this.confirmPassword) {
                this.modalError = 'Passwords do not match.';
                return;
            }
            this.otpLoading = true;
            try {
                const res = await fetch('{{ route("profile.password.sendOtp") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ current_password: this.currentPassword })
                });
                const data = await res.json();
                if (data.success) {
                    this.otpStep = 'otp';
                    this.$nextTick(() => {
                        const inputs = Array.isArray(this.$refs.otpInput) ? this.$refs.otpInput : [this.$refs.otpInput];
                        if (inputs[0]) inputs[0].focus();
                    });
                } else {
                    this.modalError = data.message || 'Failed to send OTP.';
                }
            } catch (err) {
                this.modalError = 'Network error. Please try again.';
            }
            this.otpLoading = false;
        },

        async verifyPasswordOtp() {
            this.modalError = '';
            this.otpLoading = true;
            try {
                const res = await fetch('{{ route("profile.password.verifyOtp") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({
                        otp: this.otpCode,
                        current_password: this.currentPassword,
                        new_password: this.newPassword,
                        new_password_confirmation: this.confirmPassword,
                    })
                });
                const data = await res.json();
                if (data.success) {
                    this.otpStep = 'success';
                } else {
                    this.modalError = data.message || 'Invalid OTP.';
                }
            } catch (err) {
                this.modalError = 'Network error. Please try again.';
            }
            this.otpLoading = false;
        }
    }));
});
</script>
@endsection
