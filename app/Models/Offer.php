<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    use HasFactory;
    protected $fillable = [
        'restaurant_id',
        'title',
        'goal_type',
        'target_value',
        'discount_percent',
        'expiry_date'
    ];

    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }
}
