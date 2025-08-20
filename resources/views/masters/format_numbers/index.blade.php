@extends('dashboard')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between mb-3">
        <h2 class="fw-bold">Format Number Master</h2>
        <a href="{{ route('format-number-masters.create') }}" class="btn btn-primary">
            <i class="fa fa-plus me-2"></i> Add Format Number
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($formats->count())
    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>Format Type</th>
                <th>Format Number</th>
                <th>Format Title</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($formats as $index => $format)
            <tr>
                <td>{{ $formats->firstItem() + $index }}</td>
                <td>{{ $format->format_type }}</td>
                <td>{{ $format->format_number }}</td>
                <td>{{ $format->format_title }}</td>
                <td>
                    @if($format->status === 'Active')
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-secondary">Inactive</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $formats->links() }}
    @else
    <p class="text-center">No Format Number records found.</p>
    @endif
</div>
@endsection
