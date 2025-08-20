<?php

namespace App\Models\Masters;

use Illuminate\Database\Eloquent\Model;

class ActivityMaster extends Model
{
    protected $table = 'activity_masters';

    protected $fillable = [
        'role_id',
        'activity_title',
        'status',
    ];

    public function role()
    {
        return $this->belongsTo(RoleTitle::class, 'role_id');
    }
}
