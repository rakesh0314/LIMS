@extends('dashboard')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between mb-3">
        <h2 class="fw-bold">RNR Master</h2>
        <a href="{{ route('rnr-masters.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Add RNR Master
        </a>
    </div>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>Role Name</th>
                <th>No. of Appointments</th>
                <th>From Date</th>
                <th>Department ID</th>
                <th>Section ID</th>
                <th>Reporting To</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rnrMasters as $index => $rnr)
            <tr>
                <td>{{ $rnrMasters->firstItem() + $index }}</td>
                <td>{{ $rnr->role_name }}</td>
                <td>{{ $rnr->number_of_appointments }}</td>
                <td>{{ $rnr->from_date }}</td>
                <td>{{ $rnr->department_id }}</td>
                <td>{{ $rnr->section_id }}</td>
                <td>{{ $rnr->reporting_to }}</td>
                <td>
                    @if($rnr->status === 'Active')
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-secondary">Inactive</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="8" class="text-center">No records found.</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $rnrMasters->links() }}
</div>
@endsection
