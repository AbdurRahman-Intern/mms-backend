<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Project;

class File extends Model
{
    protected $fillable = ['project_id', 'file_path', 'type'];

    public function project(){
       return $this->belongsTo(Project::class);
   }
}
