<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $table = 'companies';

    public function modules()
    {
        return $this->hasMany('App\ModulePermissions', 'company_id','id') ;
    }

}
