<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'company_name',
        'logo',
        'whatsapp',
        'address',
        'email',
        'facebook',
        'instagram',
        'opening_hours',
    ];
}
