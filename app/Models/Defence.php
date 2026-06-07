<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Defence extends Model
{
    protected $fillable = ['project_id', 'date', 'time', 'mid_marks', 'fnal_marks', 'total_marks'];

    public function project(){
        return $this->belongsTo(Project::class);
    }
}
