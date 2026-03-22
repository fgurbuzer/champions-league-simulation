<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class User extends Model
{
    protected $table = 'users';



    public function modules()
    {
        return $this->hasMany('App\ModulePermissions', 'company_id','company_id') ;
    }





}
