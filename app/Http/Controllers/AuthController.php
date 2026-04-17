<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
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

        User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'full_name' => $request->full_name,
            'email' => $request->email,
            'student_id' => $request->student_id,
            'program_id' => $request->program_id,
            'role' => 'voter',
            'status' => 'active',
        ]);

        return redirect()->route('login')->with('success', 'Registration successful! Please login.');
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
