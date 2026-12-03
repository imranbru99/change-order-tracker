<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChangeOrderTrackerCrew extends Model
{
    protected $table = 'b0242_crew';

    protected $fillable = ['role_title', 'phone_no', 'station_name', 'review_on', 'overtime_ok', 'emergency_name'];

    protected $casts = ['review_on' => 'date', 'overtime_ok' => 'boolean'];
}
