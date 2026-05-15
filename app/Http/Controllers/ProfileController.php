<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function show()
    {
        $user = auth()->user();
        $user->load('program');
        $programs = Program::orderBy('college')->orderBy('name')->get();

        // Voters can set their program ONCE — after that it's locked
        $programLocked = $user->isVoter() && $user->program_id !== null;

        return view('profile.show', compact('user', 'programs', 'programLocked'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'full_name' => 'required|max:100',
            'student_id' => 'nullable|max:50|regex:/^M-/i|unique:users,student_id,' . $user->id,
            'program_id' => 'nullable|exists:programs,id',
            'current_password' => 'nullable',
            'new_password' => 'nullable|min:8|confirmed',
        ]);

        $user->full_name = $request->full_name;
        $user->student_id = $request->student_id;

        // Voters can only set program if it's not already set (one-time only)
        if ($user->isVoter()) {
            if ($user->program_id === null && $request->program_id) {
                $user->program_id = $request->program_id;
            }
            // If already set, silently ignore — only admins can change it
        } else {
            // Admins can always change their program
            $user->program_id = $request->program_id;
        }

        // Password change (optional)
        if ($request->filled('new_password')) {
            if ($request->filled('current_password') && !Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect.']);
            }
            $user->password = Hash::make($request->new_password);
        }

        $user->save();

        return redirect()->route('profile.show')->with('success', 'Profile updated successfully!');
    }
}
