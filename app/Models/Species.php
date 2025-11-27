<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Species extends Model
{
    protected $fillable = [
        'plant_id',
        'name',
        'code',
        'size',
        'count',
    ];

    public static function generateCode(): string
    {
        // Example: SP-8CHAR, e.g. SP-3F7K9A2B
        do {
            $code = 'SP-' . Str::upper(Str::random(6));
        } while (self::where('code', $code)->exists());

        return $code;
    }
    public function plant(): BelongsTo
    {
        return $this->belongsTo(Plant::class);
    }

    public function entries(): HasMany
    {
        return $this->hasMany(PlantEntry::class);
    }
}
