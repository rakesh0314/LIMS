@extends('dashboard')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold">Activity Master</h2>
        <a href="{{ route('activity-masters.create') }}" class="btn btn-primary">
            <i class="fa fa-plus me-2"></i> Add Activity
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($activities->count())
    <table class="table table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Role</th>
                <th>Activity Title</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($activities as $index => $activity)
            <tr>
                <td>{{ $activities->firstItem() + $index }}</td>
                <td>{{ $activity->role->role_title ?? 'N/A' }}</td>
                <td>{{ $activity->activity_title }}</td>
                <td>
                    @if($activity->status === 'Active')
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-secondary">Inactive</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $activities->links() }}
    @else
    <p class="text-center">No activity records found.</p>
    @endif
</div>
@endsection
