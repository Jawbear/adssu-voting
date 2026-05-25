<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id', 'action', 'description', 'subject_type', 'subject_id', 'ip_address', 'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subject()
    {
        return $this->morphTo();
    }

    /**
     * Convenient static helper to create an audit log entry.
     *
     * @param string      $action      e.g. 'election.created'
     * @param string      $description Human-readable description
     * @param Model|null  $subject     The related model instance (optional)
     * @param int|null    $userId      Override user (defaults to auth user)
     */
    public static function log(string $action, string $description, $subject = null, ?int $userId = null): self
    {
        return static::create([
            'user_id'      => $userId ?? (auth()->check() ? auth()->id() : null),
            'action'       => $action,
            'description'  => $description,
            'subject_type' => $subject ? get_class($subject) : null,
            'subject_id'   => $subject?->id,
            'ip_address'   => request()->ip(),
            'created_at'   => now(),
        ]);
    }
}
