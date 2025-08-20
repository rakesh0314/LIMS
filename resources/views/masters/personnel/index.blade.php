@extends('dashboard')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold">Personnel List</h2>
        <a href="{{ route('personnel.create') }}" class="btn btn-primary">
            <i class="fa fa-plus me-2"></i> Add Personnel
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            @if($personnels->count() > 0)
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Mobile</th>
                            <th>Department</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($personnels as $index => $person)
                        <tr>
                            <td>{{ $personnels->firstItem() + $index }}</td>
                            <td>{{ $person->first_name }} {{ $person->last_name }}</td>
                            <td>{{ $person->email }}</td>
                            <td>{{ $person->mobile }}</td>
                            <td>{{ $person->department }}</td>
                            <td>
                                @if($person->status === 'Active')
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $personnels->links() }}
            @else
                <p class="text-center">No personnel records found.</p>
            @endif
        </div>
    </div>
</div>
@endsection
