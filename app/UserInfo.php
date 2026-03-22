<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

class UserInfo extends Model
{
    protected $table = 'userinfo';

    protected static function boot()
    {
        parent::boot();


        // Trigger before saving the model
        static::saving(function ($userinfo) {
            if (auth()->check() && auth()->id() === $userinfo->user_id) {
                session()->put('user_info', $userinfo);
            }
        });

        // Trigger after updating the model
        static::updated(function ($userinfo) {
            if (auth()->check() && auth()->id() === $userinfo->user_id) {
                session()->put('user_info', $userinfo);
            }
        });

        // Trigger after saving the model (whether created or updated)
        static::saved(function ($userinfo) {
            if (auth()->check() && auth()->id() === $userinfo->user_id) {
                session()->put('user_info', $userinfo);
            }
        });

    }


}
