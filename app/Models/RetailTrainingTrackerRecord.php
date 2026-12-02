<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailTrainingTrackerRecord extends Model
{
    protected $table = 'b0032_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'shelf_price', 'renewal_on', 'sequence_no'];

    protected $casts = ['shelf_price' => 'decimal:2', 'renewal_on' => 'date'];
}
