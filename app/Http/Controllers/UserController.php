<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Program;
use App\Models\AuditLog;
use App\Services\AwsRekognitionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('program');

        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->role) {
            $query->where('role', $request->role);
        }

        $users = $query->orderBy('created_at', 'desc')->get();
        $programs = Program::orderBy('college')->orderBy('name')->get();

        return view('users.index', compact('users', 'programs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users|max:50',
            'password' => 'required|min:8',
            'full_name' => 'required|max:100',
            'email' => 'required|email|unique:users|max:100',
            'student_id' => 'nullable|max:50|unique:users,student_id',
            'program_id' => 'nullable|exists:programs,id',
            'role' => 'required|in:super_admin,admin,voter',
        ]);

        $newUser = User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'full_name' => $request->full_name,
            'email' => $request->email,
            'student_id' => $request->student_id,
            'program_id' => $request->program_id,
            'role' => $request->role,
            'status' => 'active',
        ]);

        AuditLog::log('user.created', 'Created user: ' . $newUser->full_name . ' (' . $newUser->role . ')', $newUser);

        return redirect()->route('users.index')->with('success', 'User created successfully!');
    }

    public function update(Request $request, User $user)
    {
        $rules = [
            'full_name' => 'required|max:100',
            'email' => 'required|email|max:100|unique:users,email,' . $user->id,
            'username' => 'required|max:50|unique:users,username,' . $user->id,
            'student_id' => 'nullable|max:50|unique:users,student_id,' . $user->id,
            'program_id' => 'nullable|exists:programs,id',
            'role' => 'required|in:super_admin,admin,voter',
            'status' => 'required|in:active,inactive',
        ];

        if ($request->filled('password')) {
            $rules['password'] = 'min:8';
        }

        $request->validate($rules);

        $data = [
            'full_name' => $request->full_name,
            'email' => $request->email,
            'username' => $request->username,
            'student_id' => $request->student_id,
            'program_id' => $request->program_id,
            'role' => $request->role,
            'status' => $request->status,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        AuditLog::log('user.updated', 'Updated user: ' . $user->full_name, $user);

        return redirect()->route('users.index')->with('success', 'User updated successfully!');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')->withErrors(['error' => 'You cannot delete your own account.']);
        }

        $name = $user->full_name;

        $faceIds = $user->getFaceIds();
        if (!empty($faceIds)) {
            $deleted = app(AwsRekognitionService::class)->deleteFaces($faceIds);
            if (!$deleted) {
                Log::warning('Failed to delete some AWS Rekognition faces for user: ' . $user->id);
            }
        }

        $user->delete();

        AuditLog::log('user.deleted', 'Deleted user: ' . $name);

        return redirect()->route('users.index')->with('success', 'User deleted successfully!');
    }
}
