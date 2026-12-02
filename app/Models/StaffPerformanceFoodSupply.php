<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffPerformanceFoodSupply extends Model
{
    protected $table = 'b0145_supply';

    protected $fillable = ['supplier_name', 'contact_name', 'contract_until', 'quality_ok', 'tax_number', 'currency_code'];

    protected $casts = ['contract_until' => 'date', 'quality_ok' => 'boolean'];
}
