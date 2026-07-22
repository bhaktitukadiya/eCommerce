<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class State extends Model
{
    protected $fillable = ['name'];

    public function districts(): HasMany // State Hasmany Districts 
    {
        return $this->hasMany(District::class);
    }
}
