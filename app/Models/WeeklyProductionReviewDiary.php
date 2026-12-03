<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyProductionReviewDiary extends Model
{
    protected $table = 'b0194_diary';

    protected $fillable = ['owner_name', 'follow_up_on', 'entry_body', 'attachment_ref', 'diary_note', 'happened_on'];

    protected $casts = ['follow_up_on' => 'date', 'happened_on' => 'date'];
}
