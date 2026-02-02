<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{
     protected $fillable = ['month_id','name','phone'];

    public function month() {
        return $this->belongsTo(Month::class);
    }
}
