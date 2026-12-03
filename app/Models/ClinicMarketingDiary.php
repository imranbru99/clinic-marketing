<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicMarketingDiary extends Model
{
    protected $table = 'b0331_diary';

    protected $fillable = ['attachment_ref', 'public_flag', 'next_step', 'diary_note', 'happened_at', 'severity'];

    protected $casts = ['public_flag' => 'boolean', 'happened_at' => 'datetime'];
}
