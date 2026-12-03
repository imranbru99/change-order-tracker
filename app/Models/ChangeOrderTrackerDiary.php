<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChangeOrderTrackerDiary extends Model
{
    protected $table = 'b0242_diary';

    protected $fillable = ['next_step', 'diary_note', 'happened_on', 'follow_up_on', 'cost_impact', 'public_flag'];

    protected $casts = ['happened_on' => 'date', 'follow_up_on' => 'date', 'cost_impact' => 'decimal:2', 'public_flag' => 'boolean'];
}
