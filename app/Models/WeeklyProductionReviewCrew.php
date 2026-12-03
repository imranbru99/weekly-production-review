<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyProductionReviewCrew extends Model
{
    protected $table = 'b0194_crew';

    protected $fillable = ['role_title', 'shift_name', 'station_name', 'overtime_ok', 'badge_code', 'emergency_name'];

    protected $casts = ['overtime_ok' => 'boolean'];
}
