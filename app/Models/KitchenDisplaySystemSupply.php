<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KitchenDisplaySystemSupply extends Model
{
    protected $table = 'b0084_supply';

    protected $fillable = ['supplier_name', 'pack_qty', 'lead_days', 'preferred', 'quality_ok', 'warehouse_name'];

    protected $casts = ['preferred' => 'boolean', 'quality_ok' => 'boolean'];
}
