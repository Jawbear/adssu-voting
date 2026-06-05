<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Program;
use App\Models\AuditLog;
use App\Models\OtpVerification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    // Allowed email domain for Google login
    const ALLOWED_DOMAIN = 'adssu.edu.ph';

    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $user = User::where('username', $request->username)->first();

        if ($user) {
            // Check if this is a Google-only account
            if ($user->google_id && !Hash::check($request->password, $user->password)) {
                return back()->withErrors([
                    'login' => 'This account uses Google Sign-In. Please click "Sign in with Google" below.'
                ])->withInput();
            }

            if (Hash::check($request->password, $user->password)) {
                // Super admin and admin — log in directly
                if ($user->isAdminOrAbove()) {
                    $token = \Illuminate\Support\Str::random(60);
                    $user->update(['session_token' => $token]);
                    Auth::login($user);
                    session(['session_token' => $token]);
                    AuditLog::log('auth.login', 'Admin logged in', $user);
                    return redirect()->route('dashboard');
                }

                // Voter with face registered → go to face verification
                if ($user->face_embedding) {
                    session([
                        'login_user_id' => $user->id,
                        'login_step' => 'face',
                    ]);
                    return redirect()->route('login.face');
                }

                // Voter without face → log in directly (existing users)
                $token = \Illuminate\Support\Str::random(60);
                $user->update(['session_token' => $token]);
                Auth::login($user);
                session(['session_token' => $token]);
                AuditLog::log('auth.login', 'User logged in', $user);
                return redirect()->route('dashboard');
            }
        }

        return back()->withErrors(['login' => 'Invalid username or password'])->withInput();
    }

    public function logout()
    {
        AuditLog::log('auth.logout', 'User logged out');
        Auth::logout();
        return redirect()->route('login');
    }

    // ─── Google OAuth ───────────────────────────────────────────────

    /**
     * Redirect the user to Google's OAuth consent screen.
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')
            ->with(['hd' => self::ALLOWED_DOMAIN])
            ->redirect();
    }

    /**
     * Handle the callback from Google after authentication.
     */
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            Log::error('Google OAuth Error: ' . $e->getMessage());
            return redirect()->route('login')->withErrors([
                'login' => 'Google authentication failed: ' . $e->getMessage()
            ]);
        }

        $email = $googleUser->getEmail();

        // ── Domain restriction: only @adssu.edu.ph ──
        $domain = substr(strrchr($email, "@"), 1);

        if (strtolower($domain) !== self::ALLOWED_DOMAIN) {
            return redirect()->route('google.denied')->with('denied_email', $email);
        }

        // ── Check if user already exists ──
        $user = User::where('google_id', $googleUser->getId())->first();

        if ($user) {
            // Returning user — update avatar and log in
            $token = \Illuminate\Support\Str::random(60);
            $user->update(['avatar' => $googleUser->getAvatar(), 'session_token' => $token]);
            Auth::login($user);
            session(['session_token' => $token]);
            return redirect()->route('dashboard');
        }

        // Check if the email already exists from manual registration
        $user = User::where('email', $email)->first();

        if ($user) {
            // Link Google account to existing user and log in
            $token = \Illuminate\Support\Str::random(60);
            $user->update([
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                'session_token' => $token,
            ]);
            Auth::login($user);
            session(['session_token' => $token]);
            return redirect()->route('dashboard');
        }

        // ── NEW USER: Require OTP verification ──
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiresAt = now()->addMinutes(10);

        // Remove any previous OTP for this email
        OtpVerification::where('email', $email)->delete();

        // Store Google user data + OTP
        OtpVerification::create([
            'email' => $email,
            'otp' => $otp,
            'form_data' => json_encode([
                'type' => 'google_signup',
                'google_id' => $googleUser->getId(),
                'full_name' => $googleUser->getName(),
                'avatar' => $googleUser->getAvatar(),
                'email' => $email,
            ]),
            'expires_at' => $expiresAt,
        ]);

        // Send OTP email
        $mailResult = $this->sendOtpEmail($email, $googleUser->getName(), $otp);
        if ($mailResult !== true) {
            return redirect()->route('login')->withErrors(['login' => $mailResult]);
        }

        session([
            'google_otp_email' => $email,
            'google_otp_expires_at' => $expiresAt->timestamp,
        ]);

        return redirect()->route('google.otp');
    }

    /**
     * Show OTP verification form for Google sign-up.
     */
    public function showGoogleOtpForm()
    {
        if (!session('google_otp_email')) {
            return redirect()->route('login');
        }
        return view('auth.verify-google-otp');
    }

    /**
     * Verify Google sign-up OTP and create the user.
     */
    public function verifyGoogleOtp(Request $request)
    {
        $request->validate(['otp' => 'required|string|size:6']);

        $email = session('google_otp_email');
        if (!$email) {
            return redirect()->route('login')->withErrors(['login' => 'Session expired. Please try Google sign-in again.']);
        }

        $record = OtpVerification::where('email', $email)->latest('id')->first();

        if (!$record) {
            return back()->withErrors(['otp' => 'No verification code found. Please try again.']);
        }

        if ($record->isExpired()) {
            $record->delete();
            return back()->withErrors(['otp' => 'Verification code has expired. Please resend a new one.']);
        }

        if ($record->otp !== $request->otp) {
            return back()->withErrors(['otp' => 'Invalid verification code. Please try again.']);
        }

        // OTP valid — create the user from Google data
        $formData = $record->getFormData();

        $user = User::create([
            'username' => Str::before($formData['email'], '@'),
            'password' => Hash::make(Str::random(24)),
            'full_name' => $formData['full_name'],
            'email' => $formData['email'],
            'google_id' => $formData['google_id'],
            'avatar' => $formData['avatar'],
            'role' => 'voter',
            'status' => 'active',
        ]);

        // Cleanup
        $record->delete();
        session()->forget(['google_otp_email', 'google_otp_expires_at']);

        session(['face_user_id' => $user->id]);
        return redirect()->route('register.face')->with('success', 'Google account verified! Now register your face.');
    }

    /**
     * Resend Google sign-up OTP.
     */
    public function resendGoogleOtp()
    {
        $email = session('google_otp_email');
        if (!$email) {
            return redirect()->route('login');
        }

        $record = OtpVerification::where('email', $email)->latest('id')->first();
        if (!$record) {
            return redirect()->route('login')->withErrors(['login' => 'Session expired. Please try Google sign-in again.']);
        }

        $formData = $record->getFormData();
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiresAt = now()->addMinutes(10);

        $record->update(['otp' => $otp, 'expires_at' => $expiresAt]);

        $mailResult = $this->sendOtpEmail($email, $formData['full_name'] ?? 'Student', $otp);
        if ($mailResult !== true) {
            return back()->withErrors(['otp' => $mailResult]);
        }

        session(['google_otp_expires_at' => $expiresAt->timestamp]);
        return back()->with('otp_resent', true);
    }

    /**
     * Show access denied page for non-institutional emails.
     */
    public function accessDenied()
    {
        return view('auth.access-denied');
    }
}
