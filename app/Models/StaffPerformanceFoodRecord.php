<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffPerformanceFoodRecord extends Model
{
    protected $table = 'b0145_record';

    protected $fillable = ['ticket_no', 'table_code', 'course_name', 'bill_total', 'channel_name', 'location_name'];

    protected $casts = ['bill_total' => 'decimal:2'];
}
