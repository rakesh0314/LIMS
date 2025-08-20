<?php

namespace App\Models\Masters;

use Illuminate\Database\Eloquent\Model;

class EquipmentMaster extends Model
{
    protected $table = 'equipment_masters';

    protected $fillable = [
        'equipment_name',
        'equipment_code',
        'manufacturer_name',
        'model_name',
        'year_of_make',
        'range_accuracy',
        'working_range',
        'last_calibration_date',
        'calibration_due_date',
        'calibration_certificate_number',
        'calibrated_by',
        'calibration_agency_certification_file',
        'equipment_picture',
        'warranty_status',
        'maintenance_type',
        'maintenance_frequency',
        'last_maintenance_date',
        'date_of_incident',
        'type',
        'description',
        'status',
    ];
}
