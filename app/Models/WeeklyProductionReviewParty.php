<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyProductionReviewParty extends Model
{
    protected $table = 'b0194_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'owner_name', 'channel_name', 'external_ref'];

    protected $casts = [];
}
