@extends('dashboard')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between mb-3">
        <h2 class="fw-bold">SLOC Master</h2>
        <a href="{{ route('sloc-masters.create') }}" class="btn btn-primary">
            <i class="fa fa-plus me-2"></i> Add SLOC
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($slocs->count())
    <table class="table table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Sample Type</th>
                <th>WH</th>
                <th>Bin</th>
                <th>Sub Bin</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($slocs as $index => $sloc)
            <tr>
                <td>{{ $slocs->firstItem() + $index }}</td>
                <td>{{ $sloc->select_sample_type }}</td>
                <td>{{ $sloc->wh }}</td>
                <td>{{ $sloc->bin }}</td>
                <td>{{ $sloc->sub_bin }}</td>
                <td>
                    @if($sloc->status === 'Active')
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-secondary">Inactive</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $slocs->links() }}
    @else
    <p class="text-center">No SLOC records found.</p>
    @endif
</div>
@endsection
