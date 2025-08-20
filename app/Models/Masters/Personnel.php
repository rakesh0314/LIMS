<?php

namespace App\Models\Masters;

use Illuminate\Database\Eloquent\Model;

class Personnel extends Model
{
    protected $table = 'personnels';

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'mobile',
        'gender',
        'dob',
        'marital_status',
        'photo',
        'id_proof_title',
        'id_proof_file',
        'department',
        'section',
        'designation',
        'date_of_appointment',
        'date_of_separation',
        'status',
    ];
}
