<?php

namespace App\Http\Controllers\Masters;

use App\Http\Controllers\Controller;
use App\Models\Masters\RoleTitle;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoleTitleController extends Controller
{
    public function index()
    {
        $roles = RoleTitle::orderBy('role_title')->paginate(15);
        return view('masters.roles.index', compact('roles'));
    }

    public function create()
    {
        return view('masters.roles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'role_title' => [
                'required',
                'string',
                'max:50',
                'unique:seed_lims_role_titles,role_title',
                'regex:/^[A-Za-z\s]{1,}((,|\-|\.|\/|\(|\)|@|#)?[A-Za-z\s]*)*$/',
                function($attr, $value, $fail) {
                    if(preg_match('/(.)\1{2,}/', $value)) {
                        $fail('Too many repeating characters.');
                    }
                }
            ],
            'role_code' => [
                'required',
                'alpha_num',
                'max:10',
                'unique:seed_lims_role_titles,role_code',
                'regex:/^[A-Za-z0-9]+$/',
            ],
            'job_description' => [
                'required',
                'string',
                'max:1000',
                'regex:/^[A-Za-z0-9\s.,\-\/@#\(\)]+$/',
            ],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
        ]);

        RoleTitle::create($request->all());

        return redirect()->route('role-titles.index')->with('success', 'Role Title created successfully!');
    }
}
