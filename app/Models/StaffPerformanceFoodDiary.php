<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffPerformanceFoodDiary extends Model
{
    protected $table = 'b0145_diary';

    protected $fillable = ['owner_name', 'closed_flag', 'entry_body', 'severity', 'happened_on', 'happened_at'];

    protected $casts = ['closed_flag' => 'boolean', 'happened_on' => 'date', 'happened_at' => 'datetime'];
}
