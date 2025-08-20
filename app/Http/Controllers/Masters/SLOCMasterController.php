<?php

namespace App\Http\Controllers\Masters;

use App\Http\Controllers\Controller;
use App\Models\Masters\SLOCMaster;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SLOCMasterController extends Controller
{
    public function index()
    {
        $slocs = SLOCMaster::paginate(15);
        return view('masters.sloc.index', compact('slocs'));
    }

    public function create()
    {
        return view('masters.sloc.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'select_sample_type' => ['required', 'string', 'max:50'],
            'wh' => ['required', 'string', 'max:50', 'regex:/^[A-Za-z0-9\s\-]+$/'],
            'bin' => ['required', 'string', 'max:30', 'regex:/^[A-Za-z0-9]+$/'],
            'sub_bin' => ['required', 'string', 'max:30', 'regex:/^[A-Za-z0-9]+$/'],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
        ]);

        SLOCMaster::create($request->all());
        return redirect()->route('sloc-masters.index')->with('success', 'SLOC Master created successfully.');
    }
}
