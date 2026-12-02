<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantFileSharingDiary extends Model
{
    protected $table = 'b0146_diary';

    protected $fillable = ['owner_name', 'closed_flag', 'witness_name', 'cost_impact', 'happened_on', 'happened_at'];

    protected $casts = ['closed_flag' => 'boolean', 'cost_impact' => 'decimal:2', 'happened_on' => 'date', 'happened_at' => 'datetime'];
}
