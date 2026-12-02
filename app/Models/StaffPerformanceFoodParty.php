<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffPerformanceFoodParty extends Model
{
    protected $table = 'b0145_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'contact_name', 'city_name', 'sequence_no'];

    protected $casts = [];
}
