<?php

namespace App\Models\Masters;

use Illuminate\Database\Eloquent\Model;

class SectionMaster extends Model
{
    protected $table = 'section_masters';

    protected $fillable = [
        'section_name',
        'section_code',
        'lab_location',
        'department',
        'section_incharge',
        'section_location',
        'status',
    ];
}
