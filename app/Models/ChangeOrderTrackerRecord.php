<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChangeOrderTrackerRecord extends Model
{
    protected $table = 'b0242_record';

    protected $fillable = ['job_code', 'site_name', 'percent_done', 'quantity_count', 'external_ref', 'sequence_no'];

    protected $casts = [];
}
