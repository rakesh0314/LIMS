<?php

namespace App\Http\Controllers\Masters;

use App\Http\Controllers\Controller;
use App\Models\Masters\TestMaster;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TestMasterController extends Controller
{
    public function index()
    {
        $testMasters = TestMaster::paginate(15);
        return view('masters.tests.index', compact('testMasters'));
    }

    public function create()
    {
        return view('masters.tests.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'test_type' => ['required', 'string', 'max:50'],
            'test_short_code' => ['required', 'alpha_num', 'max:15', 'unique:seed_lims_test_masters,test_short_code'],
            'test_duration_days' => ['required', 'integer', 'min:1'],
            'ista_method_reference' => ['required', 'string', 'max:80', 'regex:/^[\w\s\-\:\/]+$/'],
            'status' => ['required', Rule::in(['Active', 'Inactive'])]
        ]);

        TestMaster::create($request->all());

        return redirect()->route('test-masters.index')->with('success', 'Test Master saved successfully.');
    }
}
