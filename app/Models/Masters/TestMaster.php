<?php

namespace App\Models\Masters;

use Illuminate\Database\Eloquent\Model;

class TestMaster extends Model
{
    protected $table = 'test_masters';

    protected $fillable = [
        'test_type',
        'test_short_code',
        'test_duration_days',
        'ista_method_reference',
        'status',
    ];
}
