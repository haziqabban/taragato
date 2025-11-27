<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    protected $fillable = [
        'name','location','description','purpose','price','address',
        'bedrooms','square_ft','car_parking','year_built',
        'dim_dining','dim_kitchen','dim_living','dim_master','dim_bed2','dim_other',
        'amenities','cover_image','gallery','active',
    ];

    protected $casts = [
        'amenities' => 'array',
        'gallery'   => 'array',
        'active'    => 'boolean',
    ];

    public function getCoverUrlAttribute(): ?string
    {
        return $this->cover_image ? asset('storage/'.$this->cover_image) : null;
    }
}

