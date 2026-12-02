<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KitchenDisplaySystemCash extends Model
{
    protected $table = 'b0084_cash';

    protected $fillable = ['money_title', 'issued_on', 'money_state', 'receipt_sent', 'currency_code', 'money_note'];

    protected $casts = ['issued_on' => 'date', 'receipt_sent' => 'boolean'];
}
