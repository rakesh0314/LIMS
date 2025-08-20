<?php

namespace App\Models\Masters;

use Illuminate\Database\Eloquent\Model;

class SLOCMaster extends Model
{
    protected $table = 'sloc_masters';

    protected $fillable = [
        'select_sample_type',
        'wh',
        'bin',
        'sub_bin',
        'status',
    ];
}
