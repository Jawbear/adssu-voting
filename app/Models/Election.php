<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Election extends Model
{
    protected $fillable = ['title', 'description', 'start_date', 'end_date', 'status'];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    /**
     * Auto-close expired elections and auto-activate pending ones on every access.
     */
    protected static function booted()
    {
        static::retrieved(function () {
            // Only run once per request
            if (app()->bound('elections_auto_status_checked')) return;
            app()->instance('elections_auto_status_checked', true);

            $today = now()->startOfDay();

            // Auto-close: active elections past their end_date
            static::where('status', 'active')
                ->where('end_date', '<', $today)
                ->update(['status' => 'closed']);

            // Auto-activate: pending elections that have reached their start_date
            static::where('status', 'pending')
                ->where('start_date', '<=', $today)
                ->where('end_date', '>=', $today)
                ->update(['status' => 'active']);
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

    /**
     * Check if this election is open to all programs (no restriction).
     */
    public function isOpenToAll()
    {
        return $this->programs()->count() === 0;
    }

    /**
     * Check if a user can access this election based on their program.
     * Admins/super_admins always have access.
     * If no programs are assigned, the election is open to everyone.
     */
    public function isAccessibleBy(User $user)
    {
        if ($user->isAdminOrAbove()) {
            return true;
        }

        // If no programs assigned, open to all
        if ($this->isOpenToAll()) {
            return true;
        }

        // Check if the user's program is in the election's allowed programs
        if (!$user->program_id) {
            return false;
        }

        return $this->programs()->where('programs.id', $user->program_id)->exists();
    }
}
