<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Challenge extends Model
{
    protected $fillable = [
        'user_id', 'challenge_type', 'target_distance_km', 
        'food_item', 'food_calories', 'distance_covered_km',
        'calories_burned', 'duration_seconds', 'completed',
        'remaining_km', 'start_latitude', 'start_longitude',
        'end_latitude', 'end_longitude', 
        'user_weight_kg', 'started_at', 'completed_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
