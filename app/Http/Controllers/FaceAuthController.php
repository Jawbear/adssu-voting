<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\AuditLog;
use App\Services\FaceRecognitionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FaceAuthController extends Controller
{
    public function __construct(
        protected FaceRecognitionService $faceService
    ) {}

    public function showRegisterForm()
    {
        $userId = session('face_user_id');
        if (!$userId) {
            return redirect()->route('login');
        }
        return view('auth.face-register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'image' => 'required|string',
        ]);

        $userId = session('face_user_id');
        if (!$userId) {
            return response()->json(['success' => false, 'message' => 'Session expired.'], 422);
        }

        $image = $request->image;
        if (str_starts_with($image, 'data:image')) {
            $image = substr($image, strpos($image, ',') + 1);
        }

        $embedding = $this->faceService->getEmbedding($image);
        if (!$embedding) {
            return response()->json(['success' => false, 'message' => 'Face processing failed. Please try again.']);
        }

        $user = User::find($userId);
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User not found.'], 422);
        }

        $user->update(['face_embedding' => json_encode($embedding)]);

        session()->forget('face_user_id');

        AuditLog::log('auth.face_registered', 'Face registered for user', $user);

        Auth::login($user);
        $token = \Illuminate\Support\Str::random(60);
        $user->update(['session_token' => $token]);
        session(['session_token' => $token]);

        return response()->json(['success' => true, 'redirect' => route('dashboard')]);
    }

    public function skipRegister()
    {
        $userId = session('face_user_id');
        if (!$userId) {
            return redirect()->route('login');
        }

        $user = User::find($userId);
        if (!$user) {
            return redirect()->route('login');
        }

        session()->forget('face_user_id');

        AuditLog::log('auth.face_skipped', 'User skipped face registration');

        Auth::login($user);
        $token = \Illuminate\Support\Str::random(60);
        $user->update(['session_token' => $token]);
        session(['session_token' => $token]);

        return redirect()->route('dashboard');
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

        // Existing user without face registered — redirect to register face
        if (!$user->face_embedding) {
            session(['face_user_id' => $userId]);
            session()->forget(['login_user_id', 'login_step', 'login_email']);
            return redirect()->route('register.face')->with('info', 'Please register your face to continue.');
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
            return response()->json(['success' => false, 'message' => 'No face registered. Please register face first.', 'redirect' => route('register.face')]);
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
        $token = \Illuminate\Support\Str::random(60);
        $user->update(['session_token' => $token]);
        session(['session_token' => $token]);

        return response()->json(['success' => true, 'redirect' => route('dashboard')]);
    }
}
