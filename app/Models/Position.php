<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    public $timestamps = false;

    protected $fillable = ['election_id', 'title', 'description', 'max_votes', 'display_order'];

    public function election()
    {
        return $this->belongsTo(Election::class);
    }

    public function candidates()
    {
        return $this->hasMany(Candidate::class)->orderBy('full_name');
    }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }
}
