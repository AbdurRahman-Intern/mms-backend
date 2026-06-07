<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\ProjectStep;

class StepApproval extends Model
{
    protected $fillable = ['step_id', 'user_id', 'group_type', 'status', 'approved_at'];
    public function step(){
        return $this->belongsTo(ProjectStep::class, 'step_id');
    }


    public function user(){
        return $this->belongsTo(User::class);
    }
}
