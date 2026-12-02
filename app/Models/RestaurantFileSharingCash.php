<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantFileSharingCash extends Model
{
    protected $table = 'b0146_cash';

    protected $fillable = ['money_title', 'tax_amount', 'reference_code', 'receipt_sent', 'currency_code', 'approved_flag'];

    protected $casts = ['tax_amount' => 'decimal:2', 'receipt_sent' => 'boolean', 'approved_flag' => 'boolean'];
}
