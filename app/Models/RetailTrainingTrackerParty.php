<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailTrainingTrackerParty extends Model
{
    protected $table = 'b0032_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'preferred_aisle', 'phone_no', 'renewal_on'];

    protected $casts = ['renewal_on' => 'date'];
}
