<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'pet_name',       // ✅ Match DB
        'contact',        // ✅ Match DB
        'preferred_date', // ✅ Match DB  
        'preferred_time', // ✅ Match DB
        'service_type',
        'status',
        'notes',          // ✅ Add since it's in DB
        'payment_status'

    ];

    // Relationship with User (owner)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship with Pet
    public function pet()
    {
        return $this->belongsTo(Pet::class);
    }
}
