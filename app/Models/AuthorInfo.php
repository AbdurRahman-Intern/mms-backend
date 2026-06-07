<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Article;
use App\Models\User;

class AuthorInfo extends Model
{
    protected $fillable = 
        ['whats_app','position', 'org', 'city', 'country', 'edu_field', 'edu_degree', 'edu_uni', 'user_id'];
    
    public function articles () {
        return $this->belongsToMany(Article::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }
}
