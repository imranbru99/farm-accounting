<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmAccountingRecord extends Model
{
    protected $table = 'b0508_record';

    protected $fillable = ['field_code', 'crop_name', 'irrigated', 'location_name', 'money_amount', 'external_ref'];

    protected $casts = ['irrigated' => 'boolean', 'money_amount' => 'decimal:2'];
}
