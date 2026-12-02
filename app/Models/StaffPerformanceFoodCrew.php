<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffPerformanceFoodCrew extends Model
{
    protected $table = 'b0145_crew';

    protected $fillable = ['crew_name', 'hours_week', 'station_name', 'crew_note', 'emergency_name', 'language_name'];

    protected $casts = [];
}
