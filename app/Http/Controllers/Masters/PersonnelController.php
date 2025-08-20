<?php

namespace App\Http\Controllers\Masters;

use App\Http\Controllers\Controller;
use App\Models\Masters\Personnel;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class PersonnelController extends Controller
{
    public function index()
    {
        $personnels = Personnel::paginate(15);
        return view('masters.personnel.index', compact('personnels'));
    }

    public function create()
    {
        return view('masters.personnel.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => ['required','regex:/^[A-Za-z\s]+$/','max:50', function($attr, $value, $fail){
                if(preg_match('/(.)\1{2,}/', $value)) {
                    $fail('Too many repeating characters in first name.');
                }
            }],
            'last_name' => ['nullable','regex:/^[A-Za-z\s]+$/','max:50', function($attr, $value, $fail){
                if($value && preg_match('/(.)\1{2,}/', $value)) {
                    $fail('Too many repeating characters in last name.');
                }
            }],
            'email' => ['required','email','max:100','unique:personnels,email'],
            'mobile' => ['required','digits:10','regex:/^[6-9][0-9]{9}$/'],
            'gender' => ['required', Rule::in(['Male','Female','Other'])],
            'dob' => ['required','date','before_or_equal:today'],
            'marital_status' => ['required', Rule::in(['Married','Bachelor'])],
            'photo' => ['nullable','image','max:2048'],
            'id_proof_title' => ['nullable','string','max:255'],
            'id_proof_file' => ['nullable','file','mimes:jpg,jpeg,png,pdf','max:2048'],
            'department' => ['required','string','max:100'],
            'section' => ['required','string','max:100'],
            'designation' => ['required','string','max:100','regex:/^[A-Za-z0-9\s\.\,\(\)\-]+$/'],
            'date_of_appointment' => ['required','date','before_or_equal:today'],
            'date_of_separation' => ['nullable','date','after_or_equal:date_of_appointment'],
            'status' => ['required', Rule::in(['Active','Inactive'])],
        ]);

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('personnel_photos', 'public');
            $request->merge(['photo' => $photoPath]);
        }

        if ($request->hasFile('id_proof_file')) {
            $idProofPath = $request->file('id_proof_file')->store('id_proofs', 'public');
            $request->merge(['id_proof_file' => $idProofPath]);
        }

        Personnel::create($request->all());

        return redirect()->route('personnel.index')->with('success', 'Personnel added successfully.');
    }
}
