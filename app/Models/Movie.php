<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    public function actors()
    {
        return $this->belongsToMany(Actor::class);
    }


    public function reviews()
    {
       return $this->hasMany(Review::class) ;
    }
}
