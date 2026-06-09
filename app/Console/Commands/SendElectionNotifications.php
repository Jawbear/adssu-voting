<?php

namespace App\Console\Commands;

use App\Models\Election;
use App\Services\NotificationService;
use Illuminate\Console\Command;

class SendElectionNotifications extends Command
{
    protected $signature = 'election:send-notifications';
    protected $description = 'Send email notifications for auto-activated/closed elections and closing-soon reminders';

    public function handle(NotificationService $notifier)
    {
        $today = now()->startOfDay();
        $tomorrow = now()->addDay()->startOfDay();
        $sent = 0;

        // Notify for active elections that have NOT yet sent activation notice
        // but whose start_date has already passed (auto-activated or late manual)
        $activated = Election::where('status', 'active')
            ->whereNull('activated_notified_at')
            ->where('start_date', '<=', $today)
            ->get();

        foreach ($activated as $election) {
            $election->update(['activated_notified_at' => now()]);
            $notifier->sendElectionActivated($election->load('programs'));
            $sent++;
        }

        // Notify for closed elections that have NOT yet sent results notice
        // but whose end_date has already passed
        $closed = Election::where('status', 'closed')
            ->whereNull('results_notified_at')
            ->where('end_date', '<', $today)
            ->get();

        foreach ($closed as $election) {
            $election->update(['results_notified_at' => now()]);
            $notifier->sendResultsPublished($election->load('programs'));
            $sent++;
        }

        // Closing-soon reminders (elections closing tomorrow) — only if already activated-notified
        $closingSoon = Election::where('status', 'active')
            ->whereNotNull('activated_notified_at')
            ->whereDate('end_date', $tomorrow)
            ->get();

        foreach ($closingSoon as $election) {
            $notifier->sendElectionClosingSoon($election->load('programs'));
            $sent++;
        }

        $this->info("Sent {$sent} election notification(s).");
        return Command::SUCCESS;
    }
}
