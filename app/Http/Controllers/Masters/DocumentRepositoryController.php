<?php

namespace App\Http\Controllers\Masters;

use App\Http\Controllers\Controller;
use App\Models\Masters\DocumentRepository;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DocumentRepositoryController extends Controller
{
    public function index()
    {
        $documents = DocumentRepository::paginate(15);
        return view('masters.document_repository.index', compact('documents'));
    }

    public function create()
    {
        return view('masters.document_repository.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'doc_type' => ['required', 'string', 'max:50'],
            'doc_title' => ['required', 'string', 'max:100'],
            'doc_file' => ['required', 'file', 'mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png', 'max:5120'],
            'doc_format' => ['required', 'string', 'max:50'],
            'uploaded_by' => ['required', 'string', 'max:100'],
            'upload_date' => ['required', 'date', 'before_or_equal:today'],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
        ]);

        if ($request->hasFile('doc_file')) {
            $filePath = $request->file('doc_file')->store('documents', 'public');
            $request->merge(['doc_file' => $filePath]);
        }

        DocumentRepository::create($request->all());

        return redirect()->route('document-repository.index')->with('success', 'Document uploaded successfully.');
    }
}
