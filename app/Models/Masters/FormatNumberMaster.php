<?php

namespace App\Models\Masters;

use Illuminate\Database\Eloquent\Model;

class FormatNumberMaster extends Model
{
    protected $table = 'format_number_masters';

    protected $fillable = [
        'format_type',
        'format_number',
        'format_title',
        'status',
    ];
}
