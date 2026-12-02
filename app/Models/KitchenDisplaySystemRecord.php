<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KitchenDisplaySystemRecord extends Model
{
    protected $table = 'b0084_record';

    protected $fillable = ['ticket_no', 'course_name', 'fired_at', 'table_code', 'reference_code', 'quantity_count'];

    protected $casts = ['fired_at' => 'datetime'];
}
