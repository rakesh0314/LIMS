<?php

namespace App\Models\Masters;

use Illuminate\Database\Eloquent\Model;

class LocationMaster extends Model
{
    protected $table = 'location_masters';

    protected $fillable = [
        'state',
        'district',
        'tehsil',
        'location_name',
        'pin_code',
        'status',
    ];
}
