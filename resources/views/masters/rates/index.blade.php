@extends('dashboard')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold">Rate Master</h2>
        <a href="{{ route('rate-masters.create') }}" class="btn btn-primary">
            <i class="fa fa-plus me-2"></i> Add Rate
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($rates->count())
    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>Rate Type</th>
                <th>Rate Group</th>
                <th>Rate Date</th>
                <th>Rate</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rates as $index => $rate)
            <tr>
                <td>{{ $rates->firstItem() + $index }}</td>
                <td>{{ $rate->rate_type }}</td>
                <td>{{ $rate->rate_group }}</td>
                <td>{{ $rate->rate_type_date }}</td>
                <td>{{ number_format($rate->rate, 2) }}</td>
                <td>
                    @if($rate->status === 'Active')
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-secondary">Inactive</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $rates->links() }}
    @else
    <p class="text-center">No rate records found.</p>
    @endif
</div>
@endsection
