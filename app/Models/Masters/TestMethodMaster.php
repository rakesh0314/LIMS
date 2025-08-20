<?php

namespace App\Models\Masters;

use Illuminate\Database\Eloquent\Model;

class TestMethodMaster extends Model
{
    protected $table = 'test_method_masters';

    protected $fillable = [
        'test_name',
        'test_method',
        'test_method_steps',
        'temperature',
        'status',
    ];
}
