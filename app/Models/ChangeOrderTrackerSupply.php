<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChangeOrderTrackerSupply extends Model
{
    protected $table = 'b0242_supply';

    protected $fillable = ['item_name', 'lead_days', 'next_delivery', 'quality_ok', 'supply_note', 'currency_code'];

    protected $casts = ['next_delivery' => 'date', 'quality_ok' => 'boolean'];
}
