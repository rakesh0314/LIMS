@extends('dashboard')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between mb-3">
        <h2 class="fw-bold">Location Master</h2>
        <a href="{{ route('location-masters.create') }}" class="btn btn-primary">
            <i class="fa fa-plus me-2"></i> Add Location
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($locations->count())
    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>State</th>
                <th>District</th>
                <th>Tehsil</th>
                <th>Location Name</th>
                <th>PIN Code</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($locations as $index => $location)
            <tr>
                <td>{{ $locations->firstItem() + $index }}</td>
                <td>{{ $location->state }}</td>
                <td>{{ $location->district }}</td>
                <td>{{ $location->tehsil }}</td>
                <td>{{ $location->location_name }}</td>
                <td>{{ $location->pin_code }}</td>
                <td>
                    @if($location->status === 'Active')
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-secondary">Inactive</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $locations->links() }}
    @else
    <p class="text-center">No location records found.</p>
    @endif
</div>
@endsection
