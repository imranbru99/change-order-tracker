<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChangeOrderTrackerCash extends Model
{
    protected $table = 'b0242_cash';

    protected $fillable = ['payer_name', 'net_amount', 'paid_amount', 'method_name', 'late_fee', 'money_note'];

    protected $casts = ['net_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'late_fee' => 'decimal:2'];
}
