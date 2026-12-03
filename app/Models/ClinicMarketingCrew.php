<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicMarketingCrew extends Model
{
    protected $table = 'b0331_crew';

    protected $fillable = ['station_name', 'badge_code', 'emergency_name', 'language_name', 'shift_name', 'hired_on'];

    protected $casts = ['hired_on' => 'date'];
}
