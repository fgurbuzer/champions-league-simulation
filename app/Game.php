<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

class Game extends Model
{
    protected $table = 'game';

    protected $fillable = [
        'fixture_id',
        'home_club_id',
        'away_club_id',
        'home_goals',
        'away_goals',
        'played'

    ];


    public function homeTeam()
    {
        return $this->belongsTo(Club::class, 'home_club_id');
    }

    public function awayTeam()
    {
        return $this->belongsTo(Club::class, 'away_club_id');
    }

    public function fixture()
    {
        return $this->belongsTo(Fixture::class, 'fixture_id');
    }

}
