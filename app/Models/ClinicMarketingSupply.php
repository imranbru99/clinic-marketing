<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicMarketingSupply extends Model
{
    protected $table = 'b0331_supply';

    protected $fillable = ['sku_code', 'next_delivery', 'min_order', 'contract_until', 'quality_ok', 'currency_code'];

    protected $casts = ['next_delivery' => 'date', 'contract_until' => 'date', 'quality_ok' => 'boolean'];
}
