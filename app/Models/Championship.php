<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Championship extends Model
{
    protected $fillable =['name', 'sport', 'start_date', 'end_date', 'city'];

    public function teams():BelongsToMany 
    {
        return $this->belongsToMany(Team::class) 
        ->withPivot('points') //atributo extra PIVOT 
        ->withTimestamps();
    }
}
