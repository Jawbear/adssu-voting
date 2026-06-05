<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\AuditLog;
use App\Services\FaceRecognitionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class FaceAuthController extends Controller
{
    public function __construct(
        protected FaceRecognitionService $faceService
    ) {}

    public function showRegisterForm()
    {
        $regData = session('reg_data');
        if (!$regData || session('reg_step') !== 'face') {
            return redirect()->route('login');
        }
        return view('auth.face-register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'image' => 'required|string',
        ]);

        $regData = session('reg_data');
        if (!$regData || session('reg_step') !== 'face') {
            return response()->json(['success' => false, 'message' => 'Session expired. Please register again.'], 422);
        }

        $image = $request->image;
        if (str_starts_with($image, 'data:image')) {
            $image = substr($image, strpos($image, ',') + 1);
        }

        $embedding = $this->faceService->getEmbedding($image);
        if (!$embedding) {
            return response()->json(['success' => false, 'message' => 'Face processing failed. Please try again.']);
        }

        if (isset($regData['type']) && $regData['type'] === 'google_signup') {
            $user = User::create([
                'username' => Str::before($regData['email'], '@'),
                'password' => Hash::make(Str::random(24)),
                'full_name' => $regData['full_name'],
                'email' => $regData['email'],
                'google_id' => $regData['google_id'],
                'avatar' => $regData['avatar'] ?? null,
                'role' => 'voter',
                'status' => 'active',
                'face_embedding' => json_encode($embedding),
            ]);
        } else {
            $user = User::create([
                'username' => $regData['username'],
                'password' => Hash::make($regData['password']),
                'full_name' => $regData['full_name'],
                'email' => $regData['email'],
                'student_id' => $regData['student_id'] ?? null,
                'program_id' => $regData['program_id'],
                'role' => 'voter',
                'status' => 'active',
                'face_embedding' => json_encode($embedding),
            ]);
        }

        session()->forget(['reg_data', 'reg_step', 'face_user_id']);

        AuditLog::log('auth.face_registered', 'User registered with face', $user);

        Auth::login($user);
        $token = Str::random(60);
        $user->update(['session_token' => $token]);
        session(['session_token' => $token]);

        return response()->json(['success' => true, 'redirect' => route('dashboard')]);
    }

    public function showVerifyForm()
    {
        $userId = session('login_user_id');
        if (!$userId || session('login_step') !== 'face') {
            return redirect()->route('login');
        }

        $user = User::find($userId);
        if (!$user) {
            return redirect()->route('login');
        }

        if (!$user->face_embedding) {
            session()->forget(['login_user_id', 'login_step', 'login_email']);
            return redirect()->route('login')->withErrors(['login' => 'No face registered. Please contact support.']);
        }

        return view('auth.face-verify');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'image' => 'required|string',
        ]);

        $userId = session('login_user_id');
        if (!$userId || session('login_step') !== 'face') {
            return response()->json(['success' => false, 'message' => 'Session expired. Please login again.'], 422);
        }

        $image = $request->image;
        if (str_starts_with($image, 'data:image')) {
            $image = substr($image, strpos($image, ',') + 1);
        }

        $user = User::find($userId);
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User not found.'], 422);
        }

        if (!$user->face_embedding) {
            return response()->json(['success' => false, 'message' => 'No face registered.'], 422);
        }

        $currentEmbedding = $this->faceService->getEmbedding($image);
        if (!$currentEmbedding) {
            return response()->json(['success' => false, 'message' => 'Face processing failed. Please try again.']);
        }

        $isMatch = $this->faceService->compareEmbeddings($user->face_embedding, $currentEmbedding);

        if (!$isMatch) {
            return response()->json(['success' => false, 'message' => 'Face does not match. Please try again.']);
        }

        AuditLog::log('auth.face_verified', 'Face verification successful', $user);

        session()->forget(['login_user_id', 'login_step', 'login_email']);

        Auth::login($user);
        $token = Str::random(60);
        $user->update(['session_token' => $token]);
        session(['session_token' => $token]);

        return response()->json(['success' => true, 'redirect' => route('dashboard')]);
    }
}
