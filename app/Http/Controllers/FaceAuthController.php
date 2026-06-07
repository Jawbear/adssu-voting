<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\AuditLog;
use App\Services\AwsRekognitionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class FaceAuthController extends Controller
{
    public function __construct(
        protected AwsRekognitionService $aws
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
            'images' => 'required|array|min:1|max:10',
            'images.*' => 'required|string',
        ]);

        $regData = session('reg_data');
        if (!$regData || session('reg_step') !== 'face') {
            return response()->json(['success' => false, 'message' => 'Session expired. Please register again.'], 422);
        }

        $this->aws->ensureCollection();

        $faceIds = $this->aws->indexFaces($request->images);
        if (empty($faceIds)) {
            return response()->json(['success' => false, 'message' => 'No face detected in the images. Please ensure proper lighting and position.']);
        }

        $userData = [
            'username' => $regData['username'] ?? Str::before($regData['email'], '@'),
            'password' => isset($regData['password']) ? Hash::make($regData['password']) : Hash::make(Str::random(24)),
            'full_name' => $regData['full_name'],
            'email' => $regData['email'],
            'program_id' => $regData['program_id'] ?? null,
            'student_id' => $regData['student_id'] ?? null,
            'google_id' => $regData['google_id'] ?? null,
            'avatar' => $regData['avatar'] ?? null,
            'role' => 'voter',
            'status' => 'active',
            'aws_face_id' => $faceIds[0],
            'aws_face_ids' => $faceIds,
        ];

        $user = User::create($userData);

        session()->forget(['reg_data', 'reg_step', 'face_user_id']);

        AuditLog::log('auth.face_registered', 'User registered with AWS Rekognition (' . count($faceIds) . ' frames)', $user);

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

        if (!$user->face_embedding && !$user->hasFace()) {
            session()->forget(['login_user_id', 'login_step', 'login_email']);
            return redirect()->route('login')->withErrors(['login' => 'No face registered. Please contact support.']);
        }

        if ($user->face_embedding && !$user->hasFace()) {
            // Legacy face_embedding users — allow login without face while prompting re-registration
            session()->forget(['login_user_id', 'login_step', 'login_email']);
            Auth::login($user);
            $token = Str::random(60);
            $user->update(['session_token' => $token]);
            session(['session_token' => $token]);
            return redirect()->route('dashboard')->with('info', 'Your face data needs re-registration with the upgraded system. Please contact an administrator.');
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

        $user = User::find($userId);
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User not found.'], 422);
        }

        if (!$user->hasFace()) {
            return response()->json(['success' => false, 'message' => 'No face registered. Please re-register your face.'], 422);
        }

        $match = $this->aws->searchFace($request->image, 99.0);
        if (!$match) {
            return response()->json(['success' => false, 'message' => 'Face does not match. Please try again.']);
        }

        // Confirm the matched face actually belongs to this user
        if (!in_array($match['face_id'], $user->getFaceIds())) {
            Log::warning('FaceAuth: matched face ' . $match['face_id'] . ' does not match any registered face for user ' . $user->id);
            return response()->json(['success' => false, 'message' => 'Face does not match your registered face. Please try again.']);
        }

        AuditLog::log('auth.face_verified', 'Face verification successful via AWS Rekognition (similarity: ' . round($match['similarity'], 1) . '%)', $user);

        session()->forget(['login_user_id', 'login_step', 'login_email']);

        Auth::login($user);
        $token = Str::random(60);
        $user->update(['session_token' => $token]);
        session(['session_token' => $token]);

        return response()->json(['success' => true, 'redirect' => route('dashboard')]);
    }
}
