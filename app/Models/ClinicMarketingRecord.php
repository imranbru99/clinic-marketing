<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicMarketingRecord extends Model
{
    protected $table = 'b0331_record';

    protected $fillable = ['chart_no', 'clinician_name', 'fee_amount', 'priority_band', 'window_end', 'source_name'];

    protected $casts = ['fee_amount' => 'decimal:2', 'window_end' => 'datetime'];
}
