<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    protected $fillable = [
        'name',
        'description',
        'damage',
        'heal',
        'shield',
        'type',
        'ap_cost',
    ];

    protected $casts = [
        'type' => 'array',
    ];
}
