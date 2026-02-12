<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Booking extends Model
{
    // Ensure the connection matches your config/database.php mongodb key
    protected $connection = 'mongodb';
    protected $collection = 'bookings';
    
    /**
     * The attributes that are mass assignable.
     * This allows Booking::create() to save these specific fields.
     */
    protected $fillable = [
        'name', 
        'from', 
        'to', 
        'date', 
        'time', 
        'phone', 
        'seats', 
        'total', 
        'adult_count', 
        'kid_count',   
        'mpesa_code',
        'status'
    ];

    /**
     * The attributes that should be cast to native types.
     */
    protected $casts = [
        'seats'       => 'array',
        'total'       => 'float',
        'adult_count' => 'integer',
        'kid_count'   => 'integer',
        // 'date' as 'string' is often safer for bus booking filters 
        // to avoid timezone shifts during comparisons.
        'date'        => 'string', 
    ];
}