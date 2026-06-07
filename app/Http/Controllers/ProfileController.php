<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\OtpVerification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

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
        ]);

        $user->full_name = $request->full_name;
        $user->student_id = $request->student_id;

        // Voters can only set program if it's not already set (one-time only)
        if ($user->isVoter()) {
            if ($user->program_id === null && $request->program_id) {
                $user->program_id = $request->program_id;
            }
        } else {
            $user->program_id = $request->program_id;
        }

        $user->save();

        return redirect()->route('profile.show')->with('success', 'Profile updated successfully!');
    }

    /**
     * Send OTP for password change (AJAX).
     */
    public function sendPasswordOtp(Request $request)
    {
        $user = auth()->user();

        // Verify current password if provided
        if ($request->current_password) {
            if (!Hash::check($request->current_password, $user->password)) {
                return response()->json(['success' => false, 'message' => 'Current password is incorrect.']);
            }
        }

        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiresAt = now()->addMinutes(10);

        OtpVerification::where('email', $user->email)->delete();

        OtpVerification::create([
            'email' => $user->email,
            'otp' => Hash::make($otp),
            'form_data' => json_encode(['type' => 'password_change', 'user_id' => $user->id]),
            'expires_at' => $expiresAt,
        ]);

        $mailResult = $this->sendOtpEmail($user->email, $user->full_name, $otp);
        if ($mailResult !== true) {
            return response()->json(['success' => false, 'message' => $mailResult]);
        }

        return response()->json(['success' => true]);
    }

    /**
     * Verify OTP and change password (AJAX).
     */
    public function verifyPasswordOtp(Request $request)
    {
        $user = auth()->user();

        $record = OtpVerification::where('email', $user->email)->latest('id')->first();

        if (!$record) {
            return response()->json(['success' => false, 'message' => 'No verification code found.']);
        }

        if ($record->isExpired()) {
            $record->delete();
            return response()->json(['success' => false, 'message' => 'Code has expired. Please try again.']);
        }

        if (!Hash::check($request->otp, $record->otp)) {
            return response()->json(['success' => false, 'message' => 'Invalid verification code.']);
        }

        if (!$request->new_password || strlen($request->new_password) < 8) {
            return response()->json(['success' => false, 'message' => 'Password must be at least 8 characters.']);
        }

        if ($request->new_password !== $request->new_password_confirmation) {
            return response()->json(['success' => false, 'message' => 'Passwords do not match.']);
        }

        $user->update(['password' => Hash::make($request->new_password)]);
        $record->delete();

        return response()->json(['success' => true]);
    }

    /**
     * Send OTP email via Brevo HTTP API.
     */
    private function sendOtpEmail(string $toEmail, string $fullName, string $otp)
    {
        $apiKey = config('services.brevo.key');
        if (!$apiKey) {
            return 'Mail service not configured.';
        }

        try {
            $htmlContent = view('emails.otp', ['otp' => $otp, 'fullName' => $fullName])->render();

            $response = Http::withHeaders([
                'api-key' => $apiKey,
                'Content-Type' => 'application/json',
            ])->post('https://api.brevo.com/v3/smtp/email', [
                'sender' => [
                    'name' => config('mail.from.name', 'ADSSU Voting System'),
                    'email' => config('mail.from.address'),
                ],
                'to' => [['email' => $toEmail, 'name' => $fullName]],
                'subject' => 'Your ADSSU Voting System Verification Code',
                'htmlContent' => $htmlContent,
            ]);

            if ($response->successful()) {
                return true;
            }

            Log::error('Brevo API Error: ' . $response->body());
            return 'Mail error: ' . ($response->json('message') ?? 'Unknown error');
        } catch (\Exception $e) {
            Log::error('OTP Mail Error: ' . $e->getMessage());
            return 'Mail error: ' . $e->getMessage();
        }
    }
}
