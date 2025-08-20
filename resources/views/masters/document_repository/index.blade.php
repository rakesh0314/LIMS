@extends('dashboard')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between mb-3">
        <h2 class="fw-bold">Document Repository</h2>
        <a href="{{ route('document-repository.create') }}" class="btn btn-primary">
            <i class="fa fa-plus me-2"></i> Upload Document
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($documents->count())
    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>Document Type</th>
                <th>Title</th>
                <th>Format</th>
                <th>Uploaded By</th>
                <th>Upload Date</th>
                <th>Status</th>
                <th>Download</th>
            </tr>
        </thead>
        <tbody>
            @foreach($documents as $index => $doc)
            <tr>
                <td>{{ $documents->firstItem() + $index }}</td>
                <td>{{ $doc->doc_type }}</td>
                <td>{{ $doc->doc_title }}</td>
                <td>{{ $doc->doc_format }}</td>
                <td>{{ $doc->uploaded_by }}</td>
                <td>{{ $doc->upload_date }}</td>
                <td>
                    @if($doc->status == 'Active')
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-secondary">Inactive</span>
                    @endif
                </td>
                <td><a href="{{ asset('storage/' . $doc->doc_file) }}" target="_blank" class="btn btn-sm btn-outline-primary">Download</a></td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $documents->links() }}
    @else
    <p class="text-center">No documents uploaded.</p>
    @endif
</div>
@endsection
