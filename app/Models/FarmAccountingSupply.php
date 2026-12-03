<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmAccountingSupply extends Model
{
    protected $table = 'b0508_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'pack_qty', 'next_delivery', 'supply_note', 'currency_code'];

    protected $casts = ['next_delivery' => 'date'];
}
