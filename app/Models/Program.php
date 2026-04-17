<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    public $timestamps = false;

    protected $fillable = ['college', 'name', 'abbreviation'];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function elections()
    {
        return $this->belongsToMany(Election::class, 'election_program');
    }
}
