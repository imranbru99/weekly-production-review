<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyProductionReviewRecord extends Model
{
    protected $table = 'b0194_record';

    protected $fillable = ['work_order_no', 'batch_code', 'qty_good', 'reference_code', 'quantity_count', 'tax_amount'];

    protected $casts = ['tax_amount' => 'decimal:2'];
}
