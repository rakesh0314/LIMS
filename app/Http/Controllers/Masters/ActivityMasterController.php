<?php

namespace App\Http\Controllers\Masters;

use App\Http\Controllers\Controller;
use App\Models\Masters\ActivityMaster;
use App\Models\Masters\RoleTitle;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ActivityMasterController extends Controller
{
    public function index()
    {
        $activities = ActivityMaster::with('role')->paginate(15);
        return view('masters.activities.index', compact('activities'));
    }

    public function create()
    {
        $roles = RoleTitle::where('status','Active')->orderBy('role_title')->get();
        return view('masters.activities.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'role_id' => ['required', 'exists:seed_lims_role_titles,id'],
            'activity_title' => [
                'required',
                'regex:/^[A-Za-z\s\.]+$/',
                'max:100',
                'unique:seed_lims_activity_masters,activity_title',
                function ($attr, $value, $fail) {
                    if (preg_match('/(.)\1{2,}/', $value)) {
                        $fail('Too many repeated characters.');
                    }
                }
            ],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
        ]);

        ActivityMaster::create($request->all());

        return redirect()->route('activity-masters.index')->with('success', 'Activity created successfully!');
    }
}
