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
        $yesterday = now()->subDay()->startOfDay();
        $tomorrow = now()->addDay()->startOfDay();
        $sent = 0;

        // Notify for auto-activated elections (start_date was yesterday or today)
        $activated = Election::where('status', 'active')
            ->where(function ($q) use ($today, $yesterday) {
                $q->whereDate('start_date', $today)->orWhereDate('start_date', $yesterday);
            })
            ->get();

        foreach ($activated as $election) {
            $notifier->sendElectionActivated($election);
            $sent++;
        }

        // Notify for auto-closed elections (end_date was yesterday or today)
        $closed = Election::where('status', 'closed')
            ->where(function ($q) use ($today, $yesterday) {
                $q->whereDate('end_date', $today)->orWhereDate('end_date', $yesterday);
            })
            ->get();

        foreach ($closed as $election) {
            $notifier->sendResultsPublished($election);
            $sent++;
        }

        // Closing-soon reminders (elections closing tomorrow)
        $closingSoon = Election::where('status', 'active')
            ->whereDate('end_date', $tomorrow)
            ->get();

        foreach ($closingSoon as $election) {
            $notifier->sendElectionClosingSoon($election);
            $sent++;
        }

        $this->info("Sent {$sent} election notification(s).");
        return Command::SUCCESS;
    }
}
