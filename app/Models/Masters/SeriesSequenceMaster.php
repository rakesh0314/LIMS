<?php

namespace App\Models\Masters;

use Illuminate\Database\Eloquent\Model;

class SeriesSequenceMaster extends Model
{
    protected $table = 'series_sequence_masters';

    protected $fillable = [
        'series_name',
        'start_series_code',
        'end_series_code',
        'number_of_digits',
        'current_sequence',
        'status',
    ];
}
