<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailTrainingTrackerCash extends Model
{
    protected $table = 'b0032_cash';

    protected $fillable = ['money_title', 'payer_name', 'tax_amount', 'currency_code', 'approved_flag', 'money_note'];

    protected $casts = ['tax_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
