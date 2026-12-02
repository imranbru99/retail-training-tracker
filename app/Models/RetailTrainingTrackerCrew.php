<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailTrainingTrackerCrew extends Model
{
    protected $table = 'b0032_crew';

    protected $fillable = ['crew_name', 'role_title', 'active_crew', 'review_on', 'emergency_name', 'language_name'];

    protected $casts = ['active_crew' => 'boolean', 'review_on' => 'date'];
}
