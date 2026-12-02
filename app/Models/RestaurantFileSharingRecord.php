<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantFileSharingRecord extends Model
{
    protected $table = 'b0146_record';

    protected $fillable = ['ticket_no', 'table_code', 'course_name', 'bill_total', 'location_name', 'window_start'];

    protected $casts = ['bill_total' => 'decimal:2', 'window_start' => 'datetime'];
}
