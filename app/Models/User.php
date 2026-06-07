<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = [
        'username', 'password', 'full_name', 'email', 'student_id', 'program_id', 'google_id', 'avatar', 'role', 'status', 'session_token', 'aws_face_id'
    ];

    protected $hidden = ['password'];

    protected $casts = [
        'status' => 'string',
        'role' => 'string',
    ];

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function votes()
    {
        return $this->hasMany(Vote::class, 'voter_id');
    }

    public function isSuperAdmin()
    {
        return $this->role === 'super_admin';
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isVoter()
    {
        return $this->role === 'voter';
    }

    public function isAdminOrAbove()
    {
        return in_array($this->role, ['super_admin', 'admin']);
    }
}
