<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmAccountingDiary extends Model
{
    protected $table = 'b0508_diary';

    protected $fillable = ['entry_title', 'happened_at', 'location_name', 'closed_flag', 'entry_body', 'severity'];

    protected $casts = ['happened_at' => 'datetime', 'closed_flag' => 'boolean'];
}
