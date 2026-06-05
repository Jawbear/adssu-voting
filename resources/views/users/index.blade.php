@extends('layouts.app')
@section('title', 'User Management - ADSSU')

@section('content')
<div x-data="{ showModal: false, editUser: null }">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-8 fade-up">
        <div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-white">User Management</h2>
            <p class="text-white/60 text-sm mt-1">Manage system users and roles</p>
        </div>
        <button @click="showModal = true; editUser = null" class="bg-gradient-to-r from-brand-600 to-brand-700 text-white px-6 py-3 rounded-2xl font-bold text-sm hover:from-brand-700 hover:to-brand-800 transition-all shadow-lg shadow-brand-600/25 hover:shadow-brand-600/40 hover:-translate-y-0.5 active:translate-y-0 flex items-center gap-2 justify-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            New User
        </button>
    </div>

    {{-- Search & Table --}}
    <div class="bg-white rounded-2xl border border-dark-200/60 shadow-glass overflow-hidden fade-up fade-up-delay-1">
        <div class="p-5 border-b border-dark-100">
            <form action="{{ route('users.index') }}" method="GET">
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-dark-400"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg></span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, email, or username..."
                        class="w-full bg-dark-50 border-2 border-dark-200 rounded-2xl pl-11 pr-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 transition-all font-medium"
                        onchange="this.form.submit()">
                </div>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[800px]">
                <thead>
                    <tr class="bg-dark-50/80 border-b border-dark-200">
                        <th class="px-5 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-dark-500 w-14">ID</th>
                        <th class="px-5 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-dark-500">User</th>
                        <th class="px-5 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-dark-500">Email</th>
                        <th class="px-5 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-dark-500 w-28">Program</th>
                        <th class="px-5 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-dark-500 w-28">Role</th>
                        <th class="px-5 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-dark-500 w-24">Status</th>
                        <th class="px-5 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-dark-500 w-24"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-dark-100">
                    @forelse($users as $user)
                        <tr class="hover:bg-brand-50/30 transition-colors">
                            <td class="px-5 py-3.5 text-sm text-dark-400 font-mono">{{ $user->id }}</td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    @php $colors = ['super_admin' => 'from-purple-500 to-purple-600', 'admin' => 'from-gold-400 to-gold-500', 'voter' => 'from-brand-400 to-brand-600']; @endphp
                                    <div class="w-9 h-9 bg-gradient-to-br {{ $colors[$user->role] ?? $colors['voter'] }} rounded-xl flex items-center justify-center text-white text-xs font-bold shadow-sm">
                                        {{ strtoupper(substr($user->full_name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-dark-800">{{ $user->full_name }}</p>
                                        <p class="text-xs text-dark-400">{{ $user->username }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-sm text-dark-500">{{ $user->email }}</td>
                            <td class="px-5 py-3.5">
                                @if($user->program)
                                    <span class="bg-blue-50 text-blue-700 border border-blue-200 px-2 py-1 rounded-lg text-[10px] font-bold" title="{{ $user->program->name }}">{{ $user->program->abbreviation }}</span>
                                @else
                                    <span class="text-dark-300 text-xs">—</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                @php $roleColors = ['super_admin' => 'bg-purple-50 text-purple-700 border-purple-200', 'admin' => 'bg-gold-50 text-gold-700 border-gold-200', 'voter' => 'bg-brand-50 text-brand-700 border-brand-200']; @endphp
                                <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold uppercase tracking-wider border {{ $roleColors[$user->role] ?? $roleColors['voter'] }}">
                                    {{ str_replace('_', ' ', $user->role) }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5">
                                @if($user->status === 'active')
                                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-brand-600">
                                        <span class="w-2 h-2 bg-brand-500 rounded-full animate-pulse"></span> Active
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-dark-400">
                                        <span class="w-2 h-2 bg-dark-300 rounded-full"></span> Inactive
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-1.5">
                                    {{-- Edit --}}
                                    <button @click="editUser = { id: {{ $user->id }}, full_name: '{{ addslashes($user->full_name) }}', email: '{{ $user->email }}', username: '{{ $user->username }}', student_id: '{{ $user->student_id ?? '' }}', program_id: '{{ $user->program_id ?? '' }}', role: '{{ $user->role }}', status: '{{ $user->status }}' }"
                                        class="bg-blue-50 hover:bg-blue-100 text-blue-600 px-2.5 py-1.5 rounded-lg text-xs font-semibold transition" title="Edit user">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </button>
                                    {{-- Delete --}}
                                    <form action="{{ route('users.destroy', $user) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-50 hover:bg-red-100 text-red-500 px-2.5 py-1.5 rounded-lg text-xs font-semibold transition" title="Delete user" onclick="return confirm('Delete this user?')"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-16 text-center text-dark-400 text-sm">No users found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Create User Modal --}}
    <div x-show="showModal && !editUser" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-dark-900/60 backdrop-blur-sm">
        <div @click.away="showModal = false" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" class="bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden border border-dark-200/50 max-h-[90vh] flex flex-col">
            <div class="bg-gradient-to-r from-brand-700 to-brand-600 px-6 py-5 flex justify-between items-center flex-shrink-0">
                <h3 class="text-white font-bold text-lg flex items-center gap-2"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg> Add New User</h3>
                <button @click="showModal = false" class="text-white/60 hover:text-white transition w-8 h-8 rounded-lg hover:bg-white/10 flex items-center justify-center">&times;</button>
            </div>
            <form action="{{ route('users.store') }}" method="POST" class="flex flex-col overflow-hidden flex-1">
                @csrf
                <div class="p-6 space-y-4 overflow-y-auto flex-1">
                    <div>
                        <label class="block text-dark-700 font-semibold text-sm mb-2">Full Name</label>
                        <input type="text" name="full_name" required class="w-full bg-dark-50 border-2 border-dark-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 transition-all font-medium">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-dark-700 font-semibold text-sm mb-2">Student ID</label>
                            <input type="text" name="student_id" class="w-full bg-dark-50 border-2 border-dark-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 transition-all font-medium">
                        </div>
                        <div>
                            <label class="block text-dark-700 font-semibold text-sm mb-2">Email</label>
                            <input type="email" name="email" required class="w-full bg-dark-50 border-2 border-dark-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 transition-all font-medium">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-dark-700 font-semibold text-sm mb-2">Username</label>
                            <input type="text" name="username" required class="w-full bg-dark-50 border-2 border-dark-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 transition-all font-medium">
                        </div>
                        <div>
                            <label class="block text-dark-700 font-semibold text-sm mb-2">Password</label>
                            <input type="password" name="password" required class="w-full bg-dark-50 border-2 border-dark-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 transition-all font-medium">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-dark-700 font-semibold text-sm mb-2">Role</label>
                            <select name="role" class="w-full bg-dark-50 border-2 border-dark-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 transition-all font-medium">
                                <option value="voter">Voter</option>
                                <option value="admin">Admin</option>
                                <option value="super_admin">Super Admin</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-dark-700 font-semibold text-sm mb-2">Program</label>
                            <select name="program_id" class="w-full bg-dark-50 border-2 border-dark-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 transition-all font-medium">
                                <option value="">— No Program —</option>
                                @php $currentCollege = ''; @endphp
                                @foreach($programs as $program)
                                    @if($currentCollege !== $program->college)
                                        @if($currentCollege !== '') </optgroup> @endif
                                        @php $currentCollege = $program->college; @endphp
                                        <optgroup label="{{ $program->college }}">
                                    @endif
                                    <option value="{{ $program->id }}">{{ $program->abbreviation }} — {{ $program->name }}</option>
                                @endforeach
                                @if($currentCollege !== '') </optgroup> @endif
                            </select>
                        </div>
                    </div>
                </div>
                <div class="bg-dark-50 px-6 py-4 flex gap-3 border-t border-dark-100 flex-shrink-0">
                    <button type="button" @click="showModal = false" class="flex-1 bg-white border-2 border-dark-200 py-3 rounded-2xl font-semibold text-sm text-dark-600 hover:bg-dark-50 transition">Cancel</button>
                    <button type="submit" class="flex-1 bg-gradient-to-r from-brand-600 to-brand-700 text-white py-3 rounded-2xl font-bold text-sm hover:from-brand-700 hover:to-brand-800 transition-all shadow-md shadow-brand-600/20">Save User</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit User Modal --}}
    <div x-show="editUser !== null" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-dark-900/60 backdrop-blur-sm">
        <div @click.away="editUser = null" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" class="bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden border border-dark-200/50 max-h-[90vh] flex flex-col">
            <div class="bg-gradient-to-r from-blue-600 to-blue-500 px-6 py-5 flex justify-between items-center flex-shrink-0">
                <h3 class="text-white font-bold text-lg flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Edit User
                </h3>
                <button @click="editUser = null" class="text-white/60 hover:text-white transition w-8 h-8 rounded-lg hover:bg-white/10 flex items-center justify-center">&times;</button>
            </div>
            <template x-if="editUser">
                <form :action="'/users/' + editUser.id" method="POST" class="flex flex-col overflow-hidden flex-1">
                    @csrf
                    @method('PUT')
                    <div class="p-6 space-y-4 overflow-y-auto flex-1">
                        <p class="text-dark-500 text-sm">Editing <strong class="text-dark-800" x-text="editUser.full_name"></strong></p>
                        <div>
                            <label class="block text-dark-700 font-semibold text-sm mb-2">Full Name</label>
                            <input type="text" name="full_name" x-model="editUser.full_name" required class="w-full bg-dark-50 border-2 border-dark-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 transition-all font-medium">
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-dark-700 font-semibold text-sm mb-2">Student ID</label>
                                <input type="text" name="student_id" x-model="editUser.student_id" class="w-full bg-dark-50 border-2 border-dark-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 transition-all font-medium">
                            </div>
                            <div>
                                <label class="block text-dark-700 font-semibold text-sm mb-2">Email</label>
                                <input type="email" name="email" x-model="editUser.email" required class="w-full bg-dark-50 border-2 border-dark-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 transition-all font-medium">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-dark-700 font-semibold text-sm mb-2">Username</label>
                                <input type="text" name="username" x-model="editUser.username" required class="w-full bg-dark-50 border-2 border-dark-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 transition-all font-medium">
                            </div>
                            <div>
                                <label class="block text-dark-700 font-semibold text-sm mb-2">Password <span class="text-dark-400 font-normal">(leave blank to keep)</span></label>
                                <input type="password" name="password" class="w-full bg-dark-50 border-2 border-dark-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 transition-all font-medium">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-dark-700 font-semibold text-sm mb-2">Role</label>
                                <select name="role" x-model="editUser.role" class="w-full bg-dark-50 border-2 border-dark-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 transition-all font-medium">
                                    <option value="voter">Voter</option>
                                    <option value="admin">Admin</option>
                                    <option value="super_admin">Super Admin</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-dark-700 font-semibold text-sm mb-2">Status</label>
                                <select name="status" x-model="editUser.status" class="w-full bg-dark-50 border-2 border-dark-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 transition-all font-medium">
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-dark-700 font-semibold text-sm mb-2">Program</label>
                            <select name="program_id" x-model="editUser.program_id" class="w-full bg-dark-50 border-2 border-dark-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 transition-all font-medium">
                                <option value="">— No Program —</option>
                                @php $currentCollege = ''; @endphp
                                @foreach($programs as $program)
                                    @if($currentCollege !== $program->college)
                                        @if($currentCollege !== '') </optgroup> @endif
                                        @php $currentCollege = $program->college; @endphp
                                        <optgroup label="{{ $program->college }}">
                                    @endif
                                    <option value="{{ $program->id }}">{{ $program->abbreviation }} — {{ $program->name }}</option>
                                @endforeach
                                @if($currentCollege !== '') </optgroup> @endif
                            </select>
                        </div>
                    </div>
                    <div class="bg-dark-50 px-6 py-4 flex gap-3 border-t border-dark-100 flex-shrink-0">
                        <button type="button" @click="editUser = null" class="flex-1 bg-white border-2 border-dark-200 py-3 rounded-2xl font-semibold text-sm text-dark-600 hover:bg-dark-50 transition">Cancel</button>
                        <button type="submit" class="flex-1 bg-gradient-to-r from-blue-600 to-blue-700 text-white py-3 rounded-2xl font-bold text-sm hover:from-blue-700 hover:to-blue-800 transition-all shadow-md shadow-blue-600/20">Save Changes</button>
                    </div>
                </form>
            </template>
        </div>
    </div>
</div>
@endsection
