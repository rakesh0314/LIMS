<?php

namespace App\Http\Controllers\Masters;

use App\Http\Controllers\Controller;
use App\Models\Masters\LocationMaster;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LocationMasterController extends Controller
{
    public function index()
    {
        $locations = LocationMaster::paginate(15);
        return view('masters.locations.index', compact('locations'));
    }

    public function create()
    {
        return view('masters.locations.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'state' => ['required', 'string', 'max:100'],
            'district' => ['required', 'string', 'max:100'],
            'tehsil' => ['required', 'string', 'max:100'],
            'location_name' => [
                'required',
                'string',
                'max:50',
                'regex:/^[A-Za-z\s]+$/',
                function ($attr, $value, $fail) {
                    if (preg_match('/(.)\1{2,}/', $value)) {
                        $fail('Too many repeated characters in location name.');
                    }
                }
            ],
            'pin_code' => [
                'required',
                'digits:6',
                'not_in:000000,111111,222222,333333,444444,555555,666666,777777,888888,999999',
            ],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
        ]);

        LocationMaster::create($request->all());

        return redirect()->route('location-masters.index')->with('success', 'Location saved successfully.');
    }
}
