<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WaterGlass extends Model
{
    protected $table = 'water_glasses';

    protected $fillable = ['for_date', 'glasses', 'last_hour', 'target'];

    protected $casts = ['for_date' => 'date'];
}
