<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantFileSharingParty extends Model
{
    protected $table = 'b0146_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'contact_name', 'open_balance', 'balance_due'];

    protected $casts = ['open_balance' => 'decimal:2', 'balance_due' => 'decimal:2'];
}
