<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Team extends Model
{
    protected $fillable =['name', 'city', 'coach', 'logo'];

    public function championships():BelongsToMany 
    {
        return $this->belongsToMany(Championship::class) 
        ->withPivot('points') //atributo extra PIVOT 
        ->withTimestamps();
    }
}
