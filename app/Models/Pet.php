<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pet extends Model
{
    protected $fillable = [
        'name',
        'description',
        'hp',
        'type',
        'rarity',
    ];

    protected $casts = [
        'hp' => 'integer',
    ];
}
