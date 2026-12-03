<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmAccountingParty extends Model
{
    protected $table = 'b0508_party';

    protected $fillable = ['account_name', 'contact_name', 'credit_ok', 'money_amount', 'handler_name', 'external_ref'];

    protected $casts = ['credit_ok' => 'boolean', 'money_amount' => 'decimal:2'];
}
