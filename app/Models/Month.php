<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Month extends Model
{
     protected $fillable = ['name','month','year'];

    public function participants() {
        return $this->hasMany(Participant::class);
    }

    public function winners() {
        return $this->hasMany(Winner::class);
    }
}
