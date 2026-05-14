<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vote extends Model
{
    public $timestamps = false;

    protected $fillable = ['voter_id', 'election_id', 'position_id', 'candidate_id'];

    protected $casts = [
        'voted_at' => 'datetime',
    ];

    /**
     * Map created_at to voted_at for receipt generation compatibility.
     */
    public function getCreatedAtAttribute()
    {
        return $this->voted_at;
    }

    public function voter()
    {
        return $this->belongsTo(User::class, 'voter_id');
    }

    public function election()
    {
        return $this->belongsTo(Election::class);
    }

    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    public function candidate()
    {
        return $this->belongsTo(Candidate::class);
    }
}
