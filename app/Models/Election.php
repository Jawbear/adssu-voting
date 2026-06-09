<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Services\NotificationService;

class Election extends Model
{
    protected $fillable = ['title', 'description', 'start_date', 'end_date', 'status', 'activated_notified_at', 'results_notified_at'];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'activated_notified_at' => 'datetime',
        'results_notified_at' => 'datetime',
    ];

    /**
     * Auto-close expired elections and auto-activate pending ones on every access.
     * Sends notifications and marks notified_at columns to prevent duplicates.
     */
    protected static function booted()
    {
        static::retrieved(function () {
            if (app()->bound('elections_auto_status_checked')) return;
            app()->instance('elections_auto_status_checked', true);

            $today = now()->startOfDay();
            $notifier = app(NotificationService::class);

            // Auto-close active elections past their end_date
            $toClose = static::where('status', 'active')
                ->where('end_date', '<', $today)
                ->whereNull('results_notified_at')
                ->pluck('id');

            if ($toClose->isNotEmpty()) {
                static::whereIn('id', $toClose)->update([
                    'status' => 'closed',
                    'results_notified_at' => now(),
                ]);
                $closed = static::whereIn('id', $toClose)->get();
                foreach ($closed as $election) {
                    $notifier->sendResultsPublished($election);
                }
            }

            // Auto-activate pending elections that have reached their start_date
            $toActivate = static::where('status', 'pending')
                ->where('start_date', '<=', $today)
                ->where('end_date', '>=', $today)
                ->whereNull('activated_notified_at')
                ->pluck('id');

            if ($toActivate->isNotEmpty()) {
                static::whereIn('id', $toActivate)->update([
                    'status' => 'active',
                    'activated_notified_at' => now(),
                ]);
                $activated = static::whereIn('id', $toActivate)->get();
                foreach ($activated as $election) {
                    $notifier->sendElectionActivated($election);
                }
            }
        });
    }

    public function positions()
    {
        return $this->hasMany(Position::class)->orderBy('display_order');
    }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }

    public function programs()
    {
        return $this->belongsToMany(Program::class, 'election_program');
    }

    public function isOpenToAll()
    {
        return $this->programs()->count() === 0;
    }

    public function isAccessibleBy(User $user)
    {
        if ($user->isAdminOrAbove()) {
            return true;
        }

        if ($this->isOpenToAll()) {
            return true;
        }

        if (!$user->program_id) {
            return false;
        }

        return $this->programs()->where('programs.id', $user->program_id)->exists();
    }
}
