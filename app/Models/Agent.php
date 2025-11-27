<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // if you plan to login agents later
use Illuminate\Notifications\Notifiable;

class Agent extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'first_name','last_name','email','phone_number','date_of_birth','age','gender',
        'password','active','status','avatar','bio','facebook','twitter','google','linkedin',
    ];

    protected $hidden = ['password'];

    protected $casts = [
        'active' => 'boolean',
        'date_of_birth' => 'date',
    ];

    public function getNameAttribute(): string
    {
        return trim(($this->first_name ?? '') . ' ' . ($this->last_name ?? '')) ?: $this->email;
    }
}
