<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingCenterRoleProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'training_center_id',
        'created_by_user_id',
        'role_name',
        'role_key',
        'spatie_role_name',
        'is_archived',
    ];

    public function trainingCenter()
    {
        return $this->belongsTo(TrainingCenter::class, 'training_center_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }
}
