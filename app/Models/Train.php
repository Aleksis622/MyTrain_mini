<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Train extends Model
{
    protected $fillable = [
        'train_number',
        'route',
        'departure_station',
        'arrival_station',
        'travel_date',
        'departure_time',
        'arrival_time',
        'carrier',
        'platform',
        'status',
    ];
}