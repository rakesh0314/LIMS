<?php

namespace App\Http\Controllers\Masters;

use App\Http\Controllers\Controller;
use App\Models\Masters\RateMaster;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RateMasterController extends Controller
{
    public function index()
    {
        $rates = RateMaster::paginate(15);
        return view('masters.rates.index', compact('rates'));
    }

    public function create()
    {
        return view('masters.rates.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'rate_type' => ['required', 'string', 'max:50'],
            'rate_group' => ['required', 'string', 'max:50'],
            'rate_type_date' => ['required', 'date', 'before_or_equal:today'],
            'rate' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
        ]);

        RateMaster::create($request->all());

        return redirect()->route('rate-masters.index')->with('success', 'Rate Master created successfully.');
    }
}
