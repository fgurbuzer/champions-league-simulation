<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

class Club extends Model
{
    protected $table = 'club';

    protected $fillable = [
        'name',
    ];


}
