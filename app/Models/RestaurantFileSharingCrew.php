<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantFileSharingCrew extends Model
{
    protected $table = 'b0146_crew';

    protected $fillable = ['crew_name', 'hours_week', 'skill_name', 'badge_code', 'crew_note', 'emergency_name'];

    protected $casts = [];
}
