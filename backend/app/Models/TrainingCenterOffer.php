<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingCenterOffer extends Model
{
    use HasFactory;

    protected $fillable = [
        'training_center_id',
        'title',
        'description',
        'price',
        'currency',
        'duration_days',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function trainingCenter()
    {
        return $this->belongsTo(TrainingCenter::class);
    }
}
