<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantFileSharingSupply extends Model
{
    protected $table = 'b0146_supply';

    protected $fillable = ['supplier_name', 'min_order', 'contract_until', 'warehouse_name', 'supply_note', 'currency_code'];

    protected $casts = ['contract_until' => 'date'];
}
