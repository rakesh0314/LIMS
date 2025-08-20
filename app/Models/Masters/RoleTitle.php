<?php

namespace App\Models\Masters;

use Illuminate\Database\Eloquent\Model;

class RoleTitle extends Model
{
    protected $table = 'role_titles';

    protected $fillable = [
        'role_title',
        'role_code',
        'job_description',
        'status',
    ];
}
