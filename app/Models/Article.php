<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\AuthorInfo;

class Article extends Model
{
    protected $fillable = 
        ['title','publish_date', 'link', 'journal', 'iss_code'];
    
    public function authors () {
        return $this->belongsToMany(AuthorInfo::class);
    }
}
