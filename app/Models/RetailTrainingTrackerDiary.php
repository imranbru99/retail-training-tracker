<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailTrainingTrackerDiary extends Model
{
    protected $table = 'b0032_diary';

    protected $fillable = ['entry_title', 'happened_at', 'owner_name', 'severity', 'cost_impact', 'diary_note'];

    protected $casts = ['happened_at' => 'datetime', 'cost_impact' => 'decimal:2'];
}
