<?php

namespace App\Http\Controllers\Masters;

use App\Http\Controllers\Controller;
use App\Models\Masters\EquipmentMaster;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class EquipmentMasterController extends Controller
{
    public function index()
    {
        $equipment = EquipmentMaster::paginate(15);
        return view('masters.equipment.index', compact('equipment'));
    }

    public function create()
    {
        return view('masters.equipment.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'equipment_name' => ['required','string','max:100','regex:/^[A-Za-z\s\.]+$/'],
            'equipment_code' => ['required','alpha_num','max:30','unique:seed_lims_equipment_masters,equipment_code'],
            'manufacturer_name' => ['required','string','max:100','regex:/^[A-Za-z\s]+$/'],
            'model_name' => ['nullable','string','max:50','regex:/^[A-Za-z0-9\-\/]+$/'],
            'year_of_make' => ['required','digits:4','integer','between:1950,' . date('Y')],
            'range_accuracy' => ['required','string','max:80'],
            'working_range' => ['required','string','max:350'],
            'last_calibration_date' => ['required','date','before_or_equal:today'],
            'calibration_due_date' => ['required','date','after:last_calibration_date'],
            'calibration_certificate_number' => ['required','string','max:50'],
            'calibrated_by' => ['required','string','max:100'],
            'calibration_agency_certification_file' => ['nullable','file','mimes:jpg,png', 'max:2048'],
            'equipment_picture' => ['nullable','file','mimes:jpg,png', 'max:2048'],
            'warranty_status' => ['required','string','max:50'],
            'maintenance_type' => ['required', Rule::in(['Preventive', 'Corrective'])],
            'maintenance_frequency' => ['required','string','max:50'],
            'last_maintenance_date' => ['required','date','before_or_equal:today'],
            'date_of_incident' => ['nullable','date','before_or_equal:today'],
            'type' => ['required','string','max:50'],
            'description' => ['required','string','max:500'],
            'status' => ['required', Rule::in(['Active','Inactive'])]
        ]);

        if ($request->hasFile('calibration_agency_certification_file')) {
            $certFilePath = $request->file('calibration_agency_certification_file')->store('equipment/certifications', 'public');
            $request->merge(['calibration_agency_certification_file' => $certFilePath]);
        }

        if ($request->hasFile('equipment_picture')) {
            $picturePath = $request->file('equipment_picture')->store('equipment/pictures', 'public');
            $request->merge(['equipment_picture' => $picturePath]);
        }

        EquipmentMaster::create($request->all());

        return redirect()->route('equipment.index')->with('success', 'Equipment Master added successfully.');
    }
}
