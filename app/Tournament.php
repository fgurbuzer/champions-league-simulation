<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use App\Fixture;

class Tournament extends Model
{
    protected $table = 'tournament';

    protected $fillable = [
        'name',
        'total_weeks',
        'current_week',
        'status',
    ];

    public function fixtures()
    {
        return $this->hasMany(Fixture::class);
    }


}
