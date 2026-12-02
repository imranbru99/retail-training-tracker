<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailTrainingTrackerSupply extends Model
{
    protected $table = 'b0032_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'pack_qty', 'last_cost', 'warehouse_name', 'tax_number'];

    protected $casts = ['last_cost' => 'decimal:2'];
}
