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
                // Super admin and admin skip OTP — log in directly
                if ($user->isAdminOrAbove()) {
                    $token = \Illuminate\Support\Str::random(60);
                    $user->update(['session_token' => $token]);
                    Auth::login($user);
                    session(['session_token' => $token]);
                    AuditLog::log('auth.login', 'Admin logged in', $user);
                    return redirect()->route('dashboard');
                }

                // Step 1 (voters): Password verified → send OTP
                $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
                $expiresAt = now()->addMinutes(10);

                OtpVerification::where('email', $user->email)->delete();
                OtpVerification::create([
                    'email' => $user->email,
                    'otp' => $otp,
                    'form_data' => json_encode(['type' => 'login_otp', 'user_id' => $user->id]),
                    'expires_at' => $expiresAt,
                ]);

                $mailResult = $this->sendOtpEmail($user->email, $user->full_name, $otp);
                if ($mailResult !== true) {
                    return back()->withErrors(['login' => $mailResult])->withInput();
                }

                session([
                    'login_user_id' => $user->id,
                    'login_step' => 'otp',
                    'login_email' => $user->email,
                    'login_expires_at' => $expiresAt->timestamp,
                ]);

                return redirect()->route('login.otp');
            }
        }

        return back()->withErrors(['login' => 'Invalid username or password'])->withInput();
    }

    public function showLoginOtp()
    {
        if (!session('login_user_id') || session('login_step') !== 'otp') {
            return redirect()->route('login');
        }
        return view('auth.login-otp');
    }

    public function verifyLoginOtp(Request $request)
    {
        $request->validate(['otp' => 'required|string|size:6']);

        $email = session('login_email');
        if (!$email || session('login_step') !== 'otp') {
            return back()->withErrors(['otp' => 'Session expired. Please login again.']);
        }

        $record = OtpVerification::where('email', $email)->latest('id')->first();

        if (!$record) {
            return back()->withErrors(['otp' => 'No verification code found. Please login again.']);
        }

        if ($record->isExpired()) {
            $record->delete();
            return back()->withErrors(['otp' => 'Code has expired. Please login again.']);
        }

        if ($record->otp !== $request->otp) {
            return back()->withErrors(['otp' => 'Invalid verification code.']);
        }

        $record->delete();

        session(['login_step' => 'face']);

        AuditLog::log('auth.login_otp_verified', 'OTP verified during login');

        return redirect()->route('login.face');
    }

    public function resendLoginOtp()
    {
        $email = session('login_email');
        if (!$email || session('login_step') !== 'otp') {
            return redirect()->route('login');
        }

        $user = User::find(session('login_user_id'));
        if (!$user) {
            return redirect()->route('login');
        }

        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiresAt = now()->addMinutes(10);

        OtpVerification::where('email', $email)->delete();
        OtpVerification::create([
            'email' => $email,
            'otp' => $otp,
            'form_data' => json_encode(['type' => 'login_otp', 'user_id' => $user->id]),
            'expires_at' => $expiresAt,
        ]);

        $mailResult = $this->sendOtpEmail($email, $user->full_name, $otp);
        if ($mailResult !== true) {
            return back()->withErrors(['otp' => $mailResult]);
        }

        session(['login_expires_at' => $expiresAt->timestamp]);

        return back()->with('otp_resent', true);
    }

    public function showRegister()
    {
        $programs = Program::orderBy('college')->orderBy('name')->get();
        return view('auth.register', compact('programs'));
    }

    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users|max:50',
            'password' => 'required|min:8',
            'full_name' => 'required|max:100',
            'email' => 'required|email|unique:users|max:100',
            'student_id' => 'nullable|max:50|regex:/^M-/i|unique:users,student_id',
            'program_id' => 'required|exists:programs,id',
        ]);

        // Enforce @adssu.edu.ph domain on manual registration
        $domain = substr(strrchr($request->email, "@"), 1);
        if (strtolower($domain) !== self::ALLOWED_DOMAIN) {
            return back()->withErrors([
                'email' => 'Only institutional emails ending in @' . self::ALLOWED_DOMAIN . ' are allowed.'
            ])->withInput();
        }

        // Generate 6-digit OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiresAt = now()->addMinutes(10);

        // Remove any previous OTP for this email
        OtpVerification::where('email', $request->email)->delete();

        // Store OTP + form data
        OtpVerification::create([
            'email' => $request->email,
            'otp' => $otp,
            'form_data' => json_encode($request->only(['username', 'password', 'full_name', 'email', 'student_id', 'program_id'])),
            'expires_at' => $expiresAt,
        ]);

        // Send OTP email via Brevo HTTP API
        $mailResult = $this->sendOtpEmail($request->email, $request->full_name, $otp);
        if ($mailResult !== true) {
            return back()->withErrors(['email' => $mailResult])->withInput();
        }

        // Store email in session for the OTP page
        session([
            'otp_email' => $request->email,
            'otp_expires_at' => $expiresAt->timestamp,
        ]);

        return redirect()->route('register.otp');
    }

    /**
     * Show the OTP verification form.
     */
    public function showOtpForm()
    {
        if (!session('otp_email')) {
            return redirect()->route('register');
        }
        return view('auth.verify-otp');
    }

    /**
     * Verify the submitted OTP and complete registration.
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|string|size:6',
        ]);

        $email = session('otp_email');
        if (!$email) {
            return redirect()->route('register')->withErrors(['otp' => 'Session expired. Please register again.']);
        }

        $record = OtpVerification::where('email', $email)->latest('id')->first();

        if (!$record) {
            return back()->withErrors(['otp' => 'No verification code found. Please register again.']);
        }

        if ($record->isExpired()) {
            $record->delete();
            return back()->withErrors(['otp' => 'Verification code has expired. Please resend a new one.']);
        }

        if ($record->otp !== $request->otp) {
            return back()->withErrors(['otp' => 'Invalid verification code. Please try again.']);
        }

        // OTP is valid — create the user
        $formData = $record->getFormData();

        $user = User::create([
            'username' => $formData['username'],
            'password' => Hash::make($formData['password']),
            'full_name' => $formData['full_name'],
            'email' => $formData['email'],
            'student_id' => $formData['student_id'] ?? null,
            'program_id' => $formData['program_id'],
            'role' => 'voter',
            'status' => 'active',
        ]);

        // Cleanup
        $record->delete();
        session()->forget(['otp_email', 'otp_expires_at']);

        // Step 2: Redirect to face registration
        session(['face_user_id' => $user->id]);
        return redirect()->route('register.face')->with('success', 'Email verified! Now register your face.');
    }

    /**
     * Resend a new OTP code.
     */
    public function resendOtp(Request $request)
    {
        $email = session('otp_email');
        if (!$email) {
            return redirect()->route('register');
        }

        $record = OtpVerification::where('email', $email)->latest('id')->first();
        if (!$record) {
            return redirect()->route('register')->withErrors(['otp' => 'Session expired. Please register again.']);
        }

        // Generate new OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiresAt = now()->addMinutes(10);

        $record->update([
            'otp' => $otp,
            'expires_at' => $expiresAt,
        ]);

        $formData = $record->getFormData();

        $mailResult = $this->sendOtpEmail($email, $formData['full_name'] ?? 'Student', $otp);
        if ($mailResult !== true) {
            return back()->withErrors(['otp' => $mailResult]);
        }

        session(['otp_expires_at' => $expiresAt->timestamp]);

        return back()->with('otp_resent', true);
    }

    /**
     * Send OTP email via Brevo HTTP API (bypasses Railway SMTP port blocks).
     */
    private function sendOtpEmail(string $toEmail, string $fullName, string $otp)
    {
        $apiKey = env('BREVO_API_KEY');
        if (!$apiKey) {
            Log::error('BREVO_API_KEY not set');
            return 'Mail service not configured. Please contact admin.';
        }

        try {
            $htmlContent = view('emails.otp', [
                'otp' => $otp,
                'fullName' => $fullName,
            ])->render();

            $response = Http::withHeaders([
                'api-key' => $apiKey,
                'Content-Type' => 'application/json',
            ])->post('https://api.brevo.com/v3/smtp/email', [
                'sender' => [
                    'name' => env('MAIL_FROM_NAME', 'ADSSU Voting System'),
                    'email' => env('MAIL_FROM_ADDRESS', 'joverarocha@gmail.com'),
                ],
                'to' => [
                    ['email' => $toEmail, 'name' => $fullName],
                ],
                'subject' => 'Your ADSSU Voting System Verification Code',
                'htmlContent' => $htmlContent,
            ]);

            if ($response->successful()) {
                return true;
            }

            Log::error('Brevo API Error: ' . $response->body());
            return 'Mail error: ' . ($response->json('message') ?? 'Unknown error from mail service');
        } catch (\Exception $e) {
            Log::error('OTP Mail Error: ' . $e->getMessage());
            return 'Mail error: ' . $e->getMessage();
        }
    }

    // ─── Forgot Password ────────────────────────────────────────────

    /**
     * Show the forgot password form.
     */
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    /**
     * Send a password reset OTP to the user's email.
     */
    public function sendResetOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->withErrors(['email' => 'No account found with that email address.'])->withInput();
        }

        // Generate 6-digit OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiresAt = now()->addMinutes(10);

        // Remove any previous OTP for this email
        OtpVerification::where('email', $request->email)->delete();

        // Store OTP with password_reset type
        OtpVerification::create([
            'email' => $request->email,
            'otp' => $otp,
            'form_data' => json_encode(['type' => 'password_reset', 'user_id' => $user->id]),
            'expires_at' => $expiresAt,
        ]);

        // Send OTP email
        $mailResult = $this->sendOtpEmail($request->email, $user->full_name, $otp);
        if ($mailResult !== true) {
            return back()->withErrors(['email' => $mailResult])->withInput();
        }

        session([
            'reset_email' => $request->email,
            'reset_expires_at' => $expiresAt->timestamp,
        ]);

        return redirect()->route('password.showReset');
    }

    /**
     * Show the reset password form (OTP + new password).
     */
    public function showResetPassword()
    {
        if (!session('reset_email')) {
            return redirect()->route('password.forgot');
        }
        return view('auth.reset-password');
    }

    /**
     * Verify OTP and reset the password.
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'otp' => 'required|string|size:6',
            'password' => 'required|min:8|confirmed',
        ]);

        $email = session('reset_email');
        if (!$email) {
            return redirect()->route('password.forgot')->withErrors(['email' => 'Session expired. Please try again.']);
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

        // OTP valid — update password
        $formData = $record->getFormData();
        $user = User::find($formData['user_id'] ?? 0);

        if (!$user) {
            return back()->withErrors(['otp' => 'User not found. Please try again.']);
        }

        $user->update(['password' => Hash::make($request->password)]);

        // Cleanup
        $record->delete();
        session()->forget(['reset_email', 'reset_expires_at']);

        return redirect()->route('login')->with('success', 'Password reset successfully! Please login with your new password.');
    }

    /**
     * Resend password reset OTP.
     */
    public function resendResetOtp()
    {
        $email = session('reset_email');
        if (!$email) {
            return redirect()->route('password.forgot');
        }

        $record = OtpVerification::where('email', $email)->latest('id')->first();
        if (!$record) {
            return redirect()->route('password.forgot')->withErrors(['email' => 'Session expired. Please try again.']);
        }

        $user = User::where('email', $email)->first();
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiresAt = now()->addMinutes(10);

        $record->update(['otp' => $otp, 'expires_at' => $expiresAt]);

        $mailResult = $this->sendOtpEmail($email, $user->full_name ?? 'Student', $otp);
        if ($mailResult !== true) {
            return back()->withErrors(['otp' => $mailResult]);
        }

        session(['reset_expires_at' => $expiresAt->timestamp]);
        return back()->with('otp_resent', true);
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
