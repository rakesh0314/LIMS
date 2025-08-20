@extends('dashboard')

@section('content')
<div class="container-fluid">
    <div class="mb-3 d-flex justify-content-between align-items-center">
        <h2 class="fw-bold">Test Method Master</h2>
        <a href="{{ route('test-method-masters.create') }}" class="btn btn-primary">
            <i class="fa fa-plus me-2"></i> Add Test Method
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($methods->count())
    <table class="table table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Test Name</th>
                <th>Test Method</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($methods as $index => $method)
            <tr>
                <td>{{ $methods->firstItem() + $index }}</td>
                <td>{{ $method->test_name }}</td>
                <td>{{ Str::limit($method->test_method, 60) }}</td>
                <td>
                    @if($method->status === 'Active')
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-secondary">Inactive</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $methods->links() }}
    @else
    <p class="text-center">No test method records found.</p>
    @endif
</div>
@endsection
