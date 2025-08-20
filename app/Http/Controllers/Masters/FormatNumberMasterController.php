<?php

namespace App\Http\Controllers\Masters;

use App\Http\Controllers\Controller;
use App\Models\Masters\FormatNumberMaster;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FormatNumberMasterController extends Controller
{
    public function index()
    {
        $formats = FormatNumberMaster::paginate(15);
        return view('masters.format_numbers.index', compact('formats'));
    }

    public function create()
    {
        return view('masters.format_numbers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'format_type' => [
                'required',
                'string',
                'max:50',
                'regex:/^[A-Za-z\s]+$/'
            ],
            'format_number' => [
                'required',
                'alpha_num',
                'max:30',
                'unique:seed_lims_format_number_masters,format_number'
            ],
            'format_title' => [
                'required',
                'string',
                'max:100',
                'regex:/^[A-Za-z\s]+$/'
            ],
            'status' => ['required', Rule::in(['Active', 'Inactive'])]
        ]);

        FormatNumberMaster::create($request->all());

        return redirect()->route('format-number-masters.index')->with('success', 'Format Number Master saved successfully.');
    }
}
