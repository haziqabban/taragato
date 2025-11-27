<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePropertyRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'        => 'required|string|max:255',
            'location'    => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'purpose'     => 'required|in:rent,sale',
            'price'       => 'nullable|numeric|min:0',
            'address'     => 'nullable|string|max:500',

            'bedrooms'    => 'nullable|integer|min:0',
            'square_ft'   => 'nullable|integer|min:0',
            'car_parking' => 'nullable|integer|min:0',
            'year_built'  => 'nullable|integer|min:1800|max:'.(date('Y')+1),

            'dim_dining'  => 'nullable|string|max:50',
            'dim_kitchen' => 'nullable|string|max:50',
            'dim_living'  => 'nullable|string|max:50',
            'dim_master'  => 'nullable|string|max:50',
            'dim_bed2'    => 'nullable|string|max:50',
            'dim_other'   => 'nullable|string|max:50',

            'amenities'   => 'nullable|array',
            'amenities.*' => 'string|max:50',

            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'gallery'     => 'nullable|array',
            'gallery.*'   => 'image|mimes:jpg,jpeg,png,webp|max:4096',

            'active'      => 'nullable|boolean',
        ];
    }
}

