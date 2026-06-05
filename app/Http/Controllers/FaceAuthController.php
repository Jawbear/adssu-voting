<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\AuditLog;
use App\Services\FaceRecognitionService;
use App\Services\HuggingFaceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class FaceAuthController extends Controller
{
    public function __construct(
        protected FaceRecognitionService $faceService,
        protected HuggingFaceService $hfService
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

        $embedding = $this->hfService->getEmbedding($request->image);
        if (!$embedding) {
            return response()->json(['success' => false, 'message' => 'Face recognition service unavailable. Please try again later.']);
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

        $user = User::find($userId);
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User not found.'], 422);
        }

        if (!$user->face_embedding) {
            return response()->json(['success' => false, 'message' => 'No face registered.'], 422);
        }

        $stored = json_decode($user->face_embedding, true);
        if (!is_array($stored) || empty($stored)) {
            return response()->json(['success' => false, 'message' => 'Corrupted face data.'], 422);
        }

        $isLegacy = count($stored) <= 256;

        if ($isLegacy) {
            $currentEmbedding = $this->generatePixelEmbedding($request->image);
            if (empty($currentEmbedding)) {
                return response()->json(['success' => false, 'message' => 'Image processing error. Please try again.']);
            }
        } else {
            $currentEmbedding = $this->hfService->getEmbedding($request->image);
            if (!$currentEmbedding) {
                return response()->json(['success' => false, 'message' => 'Face recognition service unavailable. Please try again.']);
            }
        }

        if (!$this->faceService->compareEmbeddings($user->face_embedding, $currentEmbedding)) {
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

    protected function generatePixelEmbedding(string $imageBase64): array
    {
        if (!extension_loaded('gd')) return [];
        $imageData = base64_decode(substr($imageBase64, strpos($imageBase64, ',') + 1));
        $src = @imagecreatefromstring($imageData);
        if (!$src) return [];

        $thumb = imagecreatetruecolor(16, 16);
        imagecopyresampled($thumb, $src, 0, 0, 0, 0, 16, 16, imagesx($src), imagesy($src));

        $embedding = [];
        for ($y = 0; $y < 16; $y++) {
            for ($x = 0; $x < 16; $x++) {
                $rgb = imagecolorat($thumb, $x, $y);
                $r = ($rgb >> 16) & 0xFF;
                $g = ($rgb >> 8) & 0xFF;
                $b = $rgb & 0xFF;
                $embedding[] = $r * 0.299 + $g * 0.587 + $b * 0.114;
            }
        }

        imagedestroy($src);
        imagedestroy($thumb);

        return $embedding;
    }
}
