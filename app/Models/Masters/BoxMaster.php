<?php

namespace App\Models\Masters;

use Illuminate\Database\Eloquent\Model;

class BoxMaster extends Model
{
    protected $table = 'box_masters';

    protected $fillable = [
        'box_number',
        'status',
    ];
}
