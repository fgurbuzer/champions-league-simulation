<?php

namespace App\Entities;

use App\Traits\PaginationLimitTrait;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Auditable as AuditableTrait;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;

class Project extends Authenticatable implements Auditable
{
    use AuditableTrait, HasRoles, SoftDeletes, PaginationLimitTrait;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'lang',
        'is_sub_folder',
        'version',
        'app_name',
        'app_dir',
        'app_url',
        'mail_host',
        'mail_port',
        'mail_username',
        'mail_password',
        'mail_encryption',
        'mix_app_dir',
        'created_by',
    ];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = ['deleted_at'];

    /**
     * Get project builds
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function projectBuilds()
    {
        return $this->hasMany(ProjectBuild::class);
    }
}
