<?php

namespace App\Http\Controllers\Masters;

use App\Http\Controllers\Controller;
use App\Models\Masters\BoxMaster;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BoxMasterController extends Controller
{
    public function index()
    {
        $boxes = BoxMaster::paginate(15);
        return view('masters.boxes.index', compact('boxes'));
    }

    public function create()
    {
        return view('masters.boxes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'box_number' => [
                'required',
                'alpha_num',
                'max:30',
                'unique:seed_lims_box_masters,box_number',
                function ($attr, $value, $fail) {
                    if (preg_match('/(.)\1{2,}/', $value)) {
                        $fail('Too many repeating characters.');
                    }
                },
            ],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
        ]);

        BoxMaster::create($request->all());

        return redirect()->route('box-masters.index')->with('success', 'Box Master saved successfully.');
    }
}
