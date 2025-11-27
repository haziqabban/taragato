<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlantEntry extends Model
{
    protected $fillable = [
        'plant_id',
        'species_id',
        'entry_code',
        'location',
        'notes',
        'remaining_count',
    ];

    public function plant(): BelongsTo
    {
        return $this->belongsTo(Plant::class);
    }

    public function species(): BelongsTo
    {
        return $this->belongsTo(Species::class);
    }

    protected static function booted()
    {
        static::creating(function (PlantEntry $entry) {
            if (!$entry->entry_code) {
                $plant = $entry->plant ?? Plant::find($entry->plant_id);

                $prefix = strtoupper(substr(preg_replace('/\s+/', '', $plant->name), 0, 3));

                $count = static::where('plant_id', $entry->plant_id)->count() + 1;

                $entry->entry_code = $prefix . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
            }
        });
    }
}
