<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Holiday extends Model
{
    protected $fillable = [
        'training_center_id',
        'date',
        'name',
        'type',
    ];

    protected $casts = [
        'date' => 'date:Y-m-d',
    ];
}
