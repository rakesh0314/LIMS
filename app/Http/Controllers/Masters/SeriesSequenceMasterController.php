<?php

namespace App\Http\Controllers\Masters;

use App\Http\Controllers\Controller;
use App\Models\Masters\SeriesSequenceMaster;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SeriesSequenceMasterController extends Controller
{
    public function index()
    {
        $seriesSequences = SeriesSequenceMaster::paginate(15);
        return view('masters.series_sequences.index', compact('seriesSequences'));
    }

    public function create()
    {
        return view('masters.series_sequences.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'series_name' => ['required', 'string', 'max:50', 'unique:seed_lims_series_sequence_masters,series_name', 'regex:/^[A-Za-z\s]+$/'],
            'start_series_code' => ['required', 'string', 'max:30', 'unique:seed_lims_series_sequence_masters,start_series_code'],
            'end_series_code' => ['required', 'string', 'max:30', 'unique:seed_lims_series_sequence_masters,end_series_code'],
            'number_of_digits' => ['required', 'integer', 'min:1'],
            'current_sequence' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
        ]);

        SeriesSequenceMaster::create($request->all());

        return redirect()->route('series-sequence-masters.index')->with('success', 'Series Sequence Master saved successfully.');
    }
}
