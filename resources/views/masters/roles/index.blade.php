@extends('dashboard')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold">Role Title Master</h2>
        <a href="{{ route('role-titles.create') }}" class="btn btn-primary">
            <i class="fa fa-plus me-2"></i> Add Role Title
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($roles->count())
    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>Role Title</th>
                <th>Role Code</th>
                <th>Job Description</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($roles as $index => $role)
            <tr>
                <td>{{ $roles->firstItem() + $index }}</td>
                <td>{{ $role->role_title }}</td>
                <td>{{ $role->role_code }}</td>
                <td>{{ Str::limit($role->job_description, 60) }}</td>
                <td>
                    @if($role->status === 'Active')
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-secondary">Inactive</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $roles->links() }}
    @else
    <p class="text-center">No roles found.</p>
    @endif
</div>
@endsection
