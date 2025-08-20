@extends('dashboard')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between mb-3">
        <h2 class="fw-bold">Section Master</h2>
        <a href="{{ route('section-masters.create') }}" class="btn btn-primary">
            <i class="fa fa-plus me-2"></i> Add Section
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($sections->count())
    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>Section Name</th>
                <th>Section Code</th>
                <th>Lab Location</th>
                <th>Department</th>
                <th>Section Incharge</th>
                <th>Section Location</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sections as $index => $section)
            <tr>
                <td>{{ $sections->firstItem() + $index }}</td>
                <td>{{ $section->section_name }}</td>
                <td>{{ $section->section_code }}</td>
                <td>{{ $section->lab_location }}</td>
                <td>{{ $section->department }}</td>
                <td>{{ $section->section_incharge }}</td>
                <td>{{ $section->section_location }}</td>
                <td>
                    @if($section->status === 'Active')
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-secondary">Inactive</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $sections->links() }}
    @else
    <p class="text-center">No section records found.</p>
    @endif
</div>
@endsection
