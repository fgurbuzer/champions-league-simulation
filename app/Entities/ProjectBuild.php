<?php

namespace App\Entities;

use App\Entities\Project;
use App\Traits\PaginationLimitTrait;
use UnexpectedValueException;
use Illuminate\Database\Eloquent\Model;

class ProjectBuild extends Model
{
    use PaginationLimitTrait;

    protected $statuses = [
        'waiting' => 'WAITING',
        'validating' => 'VALIDATING',
        'storing' => 'STORING',
        'validation_failed' => 'VALIDATION FAILED',
        'storing_failed' => 'STORING FAILED',
        'complete' => 'COMPLETE'
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'file_path',
        'project_id',
    ];

    protected $casts = [
        'storing_errors' => 'array',
        'validating_errors' => 'array',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * @param $status
     */
    public function setStatus($status)
    {
        if (!in_array($status, array_keys($this->statuses))) {
            throw new UnexpectedValueException('Invalid status supplied for Rate File');
        }

        $this->status = $status;
    }

    /**
     * @return mixed
     */
    public function getStatusLabel()
    {
        if (!empty($this->statuses[$this->status])) {
            return $this->statuses[$this->status];
        }

        return '';
    }
}
