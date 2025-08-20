<?php

namespace App\Models\Masters;

use Illuminate\Database\Eloquent\Model;

class RateMaster extends Model
{
    protected $table = 'rate_masters';

    protected $fillable = [
        'rate_type',
        'rate_group',
        'rate_type_date',
        'rate',
        'status',
    ];
}
