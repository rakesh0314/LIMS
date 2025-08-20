<?php

namespace App\Http\Controllers\Masters;

use App\Http\Controllers\Controller;
use App\Models\Masters\TestMethodMaster;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TestMethodMasterController extends Controller
{
    public function index()
    {
        $methods = TestMethodMaster::paginate(15);
        return view('masters.test_methods.index', compact('methods'));
    }

    public function create()
    {
        return view('masters.test_methods.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'test_name' => ['required', 'max:50', 'string'],
            'test_method' => ['required', 'max:100', 'string'],
            'test_method_steps' => ['required', 'string'],
            'temperature' => ['nullable', 'numeric'],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
        ]);

        TestMethodMaster::create($request->all());

        return redirect()->route('test-method-masters.index')->with('success', 'Test Method created successfully.');
    }
}
