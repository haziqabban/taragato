<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plant extends Model
{
    protected $fillable = ['name', 'code'];

    public function species(): HasMany
    {
        return $this->hasMany(Species::class);
    }

    public function entries(): HasMany
    {
        return $this->hasMany(PlantEntry::class);
    }
}
