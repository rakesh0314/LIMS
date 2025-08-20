@extends('dashboard')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between mb-3">
        <h2 class="fw-bold">Test Master</h2>
        <a href="{{ route('test-masters.create') }}" class="btn btn-primary">
            <i class="fa fa-plus me-2"></i> Add Test
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($testMasters->count())
    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>Test Type</th>
                <th>Test Short Code</th>
                <th>Duration (Days)</th>
                <th>ISTA Method Reference</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($testMasters as $index => $test)
            <tr>
                <td>{{ $testMasters->firstItem() + $index }}</td>
                <td>{{ $test->test_type }}</td>
                <td>{{ $test->test_short_code }}</td>
                <td>{{ $test->test_duration_days }}</td>
                <td>{{ $test->ista_method_reference }}</td>
                <td>
                    @if($test->status === 'Active')
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-secondary">Inactive</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $testMasters->links() }}
    @else
    <p class="text-center">No tests found.</p>
    @endif
</div>
@endsection
