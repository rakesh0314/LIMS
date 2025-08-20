<?php

namespace App\Http\Controllers\Masters;

use App\Http\Controllers\Controller;
use App\Models\Masters\SectionMaster;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SectionMasterController extends Controller
{
    public function index()
    {
        $sections = SectionMaster::paginate(15);
        return view('masters.sections.index', compact('sections'));
    }

    public function create()
    {
        // Pass dropdown data here if needed
        return view('masters.sections.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'section_name' => [
                'required',
                'string',
                'max:100',
                'regex:/^[A-Za-z\s]+$/',
                function ($attr, $value, $fail) {
                    if (preg_match('/(.)\1{2,}/', $value)) {
                        $fail('Too many repeating characters in Section Name.');
                    }
                }
            ],
            'section_code' => [
                'required',
                'alpha_num',
                'max:20',
                'unique:seed_lims_section_masters,section_code'
            ],
            'lab_location' => ['required', 'string', 'max:100'],
            'department' => ['required', 'string', 'max:100'],
            'section_incharge' => ['required', 'string', 'max:100'],
            'section_location' => ['required', 'string', 'max:100'],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
        ]);

        SectionMaster::create($request->all());

        return redirect()->route('section-masters.index')->with('success', 'Section Master saved successfully.');
    }
}
