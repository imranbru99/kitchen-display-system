<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KitchenDisplaySystemDiary extends Model
{
    protected $table = 'b0084_diary';

    protected $fillable = ['entry_title', 'owner_name', 'closed_flag', 'attachment_ref', 'minutes_spent', 'public_flag'];

    protected $casts = ['closed_flag' => 'boolean', 'public_flag' => 'boolean'];
}
