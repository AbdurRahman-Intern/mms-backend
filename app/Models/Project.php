<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Department;
use App\Models\ProjectStep;
use App\Models\File;
use App\Models\User;


class Project extends Model
{
    protected $fillable = ['type', 'student_name', 'created_by', 'department_id'];
    public function department() {
        return $this->belongsTo(Department::class);
    }

    protected $casts = [
    'step5_approved_users' => 'array',
    ];

    public function steps(){
        return $this->hasMany(ProjectStep::class);
    }

    public function defence(){
        return $this->hasOne(Project::class);
    }

    public function files(){
        return $this->hasMany(File::class);
    }
    public function user(){
        return $this->belongsTo(User::class,'created_by');
    }
}
