<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = [
        'location_code', 'location','startdate', 'rank', 'rate','entity_name'
    ];
}
