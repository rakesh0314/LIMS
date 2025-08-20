@extends('dashboard')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between mb-3">
        <h2 class="fw-bold">Box Master</h2>
        <a href="{{ route('box-masters.create') }}" class="btn btn-primary">
            <i class="fa fa-plus me-2"></i> Add Box
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($boxes->count())
    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>Box Number</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($boxes as $index => $box)
            <tr>
                <td>{{ $boxes->firstItem() + $index }}</td>
                <td>{{ $box->box_number }}</td>
                <td>
                    @if($box->status === 'Active')
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-secondary">Inactive</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $boxes->links() }}
    @else
    <p class="text-center">No Box Master records found.</p>
    @endif
</div>
@endsection
