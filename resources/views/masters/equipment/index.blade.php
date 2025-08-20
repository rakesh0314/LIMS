@extends('dashboard')

@section('content')
<div class="container-fluid">
    <div class="mb-3 d-flex justify-content-between">
        <h2 class="fw-bold">Equipment Master</h2>
        <a href="{{ route('equipment.create') }}" class="btn btn-primary">
            <i class="fa fa-plus me-2"></i> Add Equipment
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($equipment->count())
    <table class="table table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Code</th>
                <th>Manufacturer</th>
                <th>Year</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($equipment as $index => $item)
            <tr>
                <td>{{ $equipment->firstItem() + $index }}</td>
                <td>{{ $item->equipment_name }}</td>
                <td>{{ $item->equipment_code }}</td>
                <td>{{ $item->manufacturer_name }}</td>
                <td>{{ $item->year_of_make }}</td>
                <td>
                    @if($item->status === 'Active')
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-secondary">Inactive</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $equipment->links() }}
    @else
    <p class="text-center">No equipment records found.</p>
    @endif
</div>
@endsection
