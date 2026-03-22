<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

class TournamentClub extends Model
{
    protected $table = 'tournament_club';

    protected $fillable = [
        'tournament_id',
        'club_id',
    ];

    public function tournament()
    {
        return $this->belongsTo(Tournament::class, 'tournament_id');
    }

    public function club()
    {
        return $this->belongsTo(Club::class, 'club_id');
    }

}
