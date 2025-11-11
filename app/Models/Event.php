<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    // Add this
    protected $fillable = [
        'title',
        'description',
        'event_date',
        'total_tickets',
        'available_tickets'
    ];
}
