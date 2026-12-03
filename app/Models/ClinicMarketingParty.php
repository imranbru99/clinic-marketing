<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicMarketingParty extends Model
{
    protected $table = 'b0331_party';

    protected $fillable = ['patient_name', 'chart_no', 'visit_count', 'next_visit', 'quantity_count', 'external_ref'];

    protected $casts = ['next_visit' => 'date'];
}
