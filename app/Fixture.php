<?php

namespace App;

use App\Game;
use App\Tournament;
use App\TournamentClub;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;


class Fixture extends Model
{
    protected $table = 'fixture';

    protected $fillable = [
        'tournament_id',
        'week',
    ];


    public function games()
    {
        return $this->hasMany(Game::class);
    }

    public function tournament()
    {
        return $this->belongsTo(Tournament::class);
    }


}
