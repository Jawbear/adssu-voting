<?php

namespace App\Services;

use App\Models\Election;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    public function sendElectionActivated(Election $election): void
    {
        $election->load('programs');
        $users = $this->getEligibleVoters($election);
        foreach ($users as $user) {
            $this->sendEmail(
                $user->email,
                $user->full_name,
                'New Election Open: ' . $election->title,
                'emails.election-activated',
                ['election' => $election, 'user' => $user, 'userName' => $user->full_name]
            );
        }
    }

    public function sendElectionClosingSoon(Election $election): void
    {
        $election->load('programs');
        $users = $this->getEligibleVoters($election);
        foreach ($users as $user) {
            $this->sendEmail(
                $user->email,
                $user->full_name,
                'Reminder: ' . $election->title . ' closing soon',
                'emails.election-closing',
                ['election' => $election, 'user' => $user, 'userName' => $user->full_name]
            );
        }
    }

    public function sendResultsPublished(Election $election): void
    {
        $election->load('programs');
        $users = $this->getEligibleVoters($election);
        foreach ($users as $user) {
            $this->sendEmail(
                $user->email,
                $user->full_name,
                'Results Published: ' . $election->title,
                'emails.election-results',
                ['election' => $election, 'user' => $user, 'userName' => $user->full_name]
            );
        }
    }

    protected function getEligibleVoters(Election $election)
    {
        if ($election->isOpenToAll()) {
            return User::where('role', 'voter')->where('status', 'active')->get();
        }

        $programIds = $election->programs->pluck('id');
        return User::whereIn('program_id', $programIds)
            ->where('role', 'voter')
            ->where('status', 'active')
            ->get();
    }

    protected function sendEmail(string $toEmail, string $toName, string $subject, string $template, array $data): void
    {
        $apiKey = config('services.brevo.key');
        if (!$apiKey) {
            Log::error('BREVO_API_KEY not set — cannot send email notification');
            return;
        }

        try {
            $htmlContent = view($template, $data)->render();

            $response = Http::withHeaders([
                'api-key' => $apiKey,
                'Content-Type' => 'application/json',
            ])->post('https://api.brevo.com/v3/smtp/email', [
                'sender' => [
                    'name' => config('mail.from.name', 'ADSSU Voting System'),
                    'email' => config('mail.from.address'),
                ],
                'to' => [['email' => $toEmail, 'name' => $toName]],
                'subject' => $subject,
                'htmlContent' => $htmlContent,
            ]);

            if (!$response->successful()) {
                Log::error('Brevo API error sending "' . $subject . '" to ' . $toEmail . ': ' . $response->body());
            }
        } catch (\Exception $e) {
            Log::error('Email notification error for ' . $toEmail . ': ' . $e->getMessage());
        }
    }
}
