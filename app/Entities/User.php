<?php

namespace App\Entities;

use App\Traits\PaginationLimitTrait;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements MustVerifyEmail
{
    use Notifiable, HasRoles, SoftDeletes, PaginationLimitTrait;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token', 'jwt_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];


    /**
     * Add a mutator to ensure hashed passwords
     */
    public function setPasswordAttribute($password)
    {
        $this->attributes['password'] = bcrypt($password);
    }

    public function category()
    {
        return $this->hasMany('App\UserCategory', 'user_id','id')->select('category.name', 'usercategory.*')->join('category', 'category.id', '=', 'usercategory.category_id') ;
    }
    public function withfavorites()
    {
        $user_id = Auth::user()->id;
        return $this->hasMany('App\Favorites', 'instructor_id','id')->select('*')->where('user_id','=',$user_id);
    }


}
