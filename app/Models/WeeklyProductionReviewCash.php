<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyProductionReviewCash extends Model
{
    protected $table = 'b0194_cash';

    protected $fillable = ['payer_name', 'issued_on', 'paid_amount', 'money_state', 'chase_on', 'currency_code'];

    protected $casts = ['issued_on' => 'date', 'paid_amount' => 'decimal:2', 'chase_on' => 'date'];
}
