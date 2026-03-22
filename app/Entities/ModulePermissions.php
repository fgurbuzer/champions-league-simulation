<?php

namespace App\Entities;

use App\Traits\PaginationLimitTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ModulePermissions extends Model
{
    use  SoftDeletes, PaginationLimitTrait;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name'
    ];






}
