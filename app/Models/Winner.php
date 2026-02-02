<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Winner extends Model
{
    protected $fillable = ['month_id','participant_id','position'];

    public function participant() {
        return $this->belongsTo(Participant::class);
    }
}
