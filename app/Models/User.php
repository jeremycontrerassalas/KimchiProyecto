<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'profile_photo',
        'is_admin',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'role' => 'integer',
        ];
    }

    public function getRoleAttribute($value): int
    {
        if ($value !== null) {
            return (int) $value;
        }

        return ($this->attributes['is_admin'] ?? false) ? 1 : 0;
    }

    public function setRoleAttribute($value): void
    {
        $this->attributes['role'] = (int) $value;

        if (array_key_exists('is_admin', $this->attributes)) {
            $this->attributes['is_admin'] = $value == 1;
        }
    }
}
