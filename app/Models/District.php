<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class District extends Model
{
    public function state(): BelongsTo  //Districts belongs to State
    {
        return $this->belongsTo(State::class);
    }
}
