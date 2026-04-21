<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobPosting extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'department',
        'type',
        'salary_range',
        'description',
        'applicants',
        'status',
    ];

    protected $casts = [
        'applicants' => 'integer',
    ];
}