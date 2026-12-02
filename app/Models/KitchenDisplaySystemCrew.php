<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KitchenDisplaySystemCrew extends Model
{
    protected $table = 'b0084_crew';

    protected $fillable = ['crew_name', 'hourly_rate', 'phone_no', 'active_crew', 'skill_name', 'review_on'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'active_crew' => 'boolean', 'review_on' => 'date'];
}
