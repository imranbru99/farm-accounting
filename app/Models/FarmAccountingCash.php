<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmAccountingCash extends Model
{
    protected $table = 'b0508_cash';

    protected $fillable = ['money_title', 'payer_name', 'paid_amount', 'currency_code', 'approved_flag', 'money_note'];

    protected $casts = ['paid_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
