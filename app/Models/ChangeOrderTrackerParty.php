<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChangeOrderTrackerParty extends Model
{
    protected $table = 'b0242_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'window_start', 'approved_flag', 'source_name'];

    protected $casts = ['window_start' => 'datetime', 'approved_flag' => 'boolean'];
}
