<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KitchenDisplaySystemParty extends Model
{
    protected $table = 'b0084_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'house_account', 'open_balance', 'balance_due'];

    protected $casts = ['house_account' => 'boolean', 'open_balance' => 'decimal:2', 'balance_due' => 'decimal:2'];
}
