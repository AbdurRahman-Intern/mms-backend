<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Faculty;
use App\Models\User;
use App\Models\Project;


class Department extends Model
{
    protected $fillable = ['name', 'faculty_id'];
    
    public function faculty(){
        return $this->belongsTo(Faculty::class);
    }

    public function users(){
        return $this->hasMany(User::class);
    }

    public function projects () {
        return $this->hasMany(Project::class);
    }
}
