<?php

namespace App\Models\Masters;

use Illuminate\Database\Eloquent\Model;

class RnrMaster extends Model
{
    protected $table = 'rnr_masters';

    protected $fillable = [
        'role_name',
        'number_of_appointments',
        'from_date',
        'department_id',
        'section_id',
        'reporting_to',
        'status',
    ];
}
