<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\StepApproval;
use App\Models\Project;

class ProjectStep extends Model
{
    public const UPDATED_AT = null;
    public const CREATED_AT = null;

    protected $fillable = ['project_id', 'step_name', 'step_order', 'status', 'is_locked', 'approved_at'];

    public function project () {
        return $this->belongsTo(Project::class);
    }

    public function approvals(){
        return $this->hasMany(StepApproval::class, 'step_id');
    }
}
