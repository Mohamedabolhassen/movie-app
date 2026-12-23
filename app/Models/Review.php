<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
          public function movie()
    {
       return $this->belongsToMany(Movie::class) ;
    }
}
