<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['email', 'password', 'is_verified', 'profile_completed'];
    protected $hidden = ['password', 'remember_token'];
    protected $casts = [
        'password' => 'hashed',
        'is_verified' => 'boolean',
        'profile_completed' => 'boolean',
    ];

    public function alumni() {
        return $this->hasOne(Alumni::class);
    }

    public function survey() {
        return $this->hasOne(Survey::class);
    }
}