<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Program;
use App\Models\OtpVerification;
use App\Mail\OtpMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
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
                Auth::login($user);
                return redirect()->route('dashboard');
            }
        }

        return back()->withErrors(['login' => 'Invalid username or password'])->withInput();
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
            'password' => 'required|min:4',
            'full_name' => 'required|max:100',
            'email' => 'required|email|unique:users|max:100',
            'student_id' => 'nullable|max:50',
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

        // Send OTP email
        try {
            Mail::to($request->email)->send(new OtpMail($otp, $request->full_name));
        } catch (\Exception $e) {
            Log::error('OTP Mail Error: ' . $e->getMessage());
            return back()->withErrors([
                'email' => 'Failed to send verification email. Please try again later.'
            ])->withInput();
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

        User::create([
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

        return redirect()->route('login')->with('success', 'Registration successful! Your email has been verified. Please login.');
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

        try {
            Mail::to($email)->send(new OtpMail($otp, $formData['full_name'] ?? 'Student'));
        } catch (\Exception $e) {
            Log::error('OTP Resend Error: ' . $e->getMessage());
            return back()->withErrors(['otp' => 'Failed to resend verification email.']);
        }

        session(['otp_expires_at' => $expiresAt->timestamp]);

        return back()->with('otp_resent', true);
    }

    public function logout()
    {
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

        // ── Find or create the user ──
        $user = User::where('google_id', $googleUser->getId())->first();

        if (!$user) {
            // Check if the email already exists from manual registration
            $user = User::where('email', $email)->first();

            if ($user) {
                // Link Google account to existing user
                $user->update([
                    'google_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                ]);
            } else {
                // Create a brand new user as voter (program can be set later by admin)
                $user = User::create([
                    'username' => Str::before($email, '@'),
                    'password' => Hash::make(Str::random(24)),
                    'full_name' => $googleUser->getName(),
                    'email' => $email,
                    'google_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                    'role' => 'voter',
                    'status' => 'active',
                ]);
            }
        } else {
            // Update avatar on every login
            $user->update(['avatar' => $googleUser->getAvatar()]);
        }

        Auth::login($user);

        return redirect()->route('dashboard');
    }

    /**
     * Show access denied page for non-institutional emails.
     */
    public function accessDenied()
    {
        return view('auth.access-denied');
    }
}
