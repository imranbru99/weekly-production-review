<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyProductionReviewSupply extends Model
{
    protected $table = 'b0194_supply';

    protected $fillable = ['item_name', 'pack_qty', 'last_cost', 'preferred', 'contact_name', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2', 'preferred' => 'boolean'];
}
