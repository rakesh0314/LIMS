@extends('dashboard')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between mb-3">
        <h2 class="fw-bold">Series Sequence Master</h2>
        <a href="{{ route('series-sequence-masters.create') }}" class="btn btn-primary">
            <i class="fa fa-plus me-2"></i> Add Series Sequence
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($seriesSequences->count())
    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>Series Name</th>
                <th>Start Series Code</th>
                <th>End Series Code</th>
                <th>No. of Digits</th>
                <th>Current Sequence</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($seriesSequences as $index => $series)
            <tr>
                <td>{{ $seriesSequences->firstItem() + $index }}</td>
                <td>{{ $series->series_name }}</td>
                <td>{{ $series->start_series_code }}</td>
                <td>{{ $series->end_series_code }}</td>
                <td>{{ $series->number_of_digits }}</td>
                <td>{{ $series->current_sequence }}</td>
                <td>
                    @if($series->status === 'Active')
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-secondary">Inactive</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $seriesSequences->links() }}
    @else
    <p class="text-center">No series sequence records found.</p>
    @endif
</div>
@endsection
