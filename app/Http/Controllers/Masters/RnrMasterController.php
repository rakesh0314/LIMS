<?php

namespace App\Http\Controllers\Masters;

use App\Http\Controllers\Controller;
use App\Models\Masters\RnrMaster;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class RnrMasterController extends Controller
{
    public function index()
    {
        $rnrMasters = RnrMaster::paginate(15);
        return view('masters.rnr.index', compact('rnrMasters'));
    }

    public function create()
    {
        // Add lookup data fetch here if needed (roles, departments, sections)
        return view('masters.rnr.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'role_name' => ['required', 'string', 'max:100'],
            'number_of_appointments' => ['required', 'integer', 'min:1'],
            'from_date' => ['required', 'date', 'before_or_equal:today'],
            'department_id' => ['required', 'integer'],
            'section_id' => ['required', 'integer'],
            'reporting_to' => ['required', 'string', 'max:100'],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
        ]);

        RnrMaster::create($request->all());

        return redirect()->route('rnr-masters.index')->with('success', 'RNR Master saved successfully.');
    }
}
