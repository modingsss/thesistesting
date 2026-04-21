<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PerformanceReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'review_date',
        'work_quality',
        'communication',
        'teamwork',
        'initiative',
        'overall_rating',
        'comments',
    ];

    protected $casts = [
        'review_date' => 'date',
        'overall_rating' => 'decimal:2',
    ];

    // Relationships
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}