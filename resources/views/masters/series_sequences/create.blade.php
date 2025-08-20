@extends('dashboard')

@section('content')
<div class="container-fluid">
    <div class="mb-3 d-flex justify-content-between">
        <h2 class="fw-bold">Add Series Sequence</h2>
        <a href="{{ route('series-sequence-masters.index') }}" class="btn btn-secondary">
            <i class="fa fa-arrow-left me-2"></i> Back
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger"><ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul></div>
    @endif

    <form action="{{ route('series-sequence-masters.store') }}" method="POST" id="seriesSequenceForm" novalidate>
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label for="series_name" class="form-label">Series Name *</label>
                <input type="text" name="series_name" id="series_name" class="form-control" maxlength="50" required value="{{ old('series_name') }}">
            </div>
            <div class="col-md-6">
                <label for="start_series_code" class="form-label">Start Series Code *</label>
                <input type="text" name="start_series_code" id="start_series_code" class="form-control" maxlength="30" required value="{{ old('start_series_code') }}">
            </div>
            <div class="col-md-6">
                <label for="end_series_code" class="form-label">End Series Code *</label>
                <input type="text" name="end_series_code" id="end_series_code" class="form-control" maxlength="30" required value="{{ old('end_series_code') }}">
            </div>
            <div class="col-md-6">
                <label for="number_of_digits" class="form-label">Number of Digits *</label>
                <input type="number" name="number_of_digits" id="number_of_digits" class="form-control" min="1" required value="{{ old('number_of_digits') }}">
            </div>
            <div class="col-md-6">
                <label for="current_sequence" class="form-label">Current Sequence</label>
                <input type="number" name="current_sequence" id="current_sequence" class="form-control" min="0" value="{{ old('current_sequence', 0) }}">
            </div>
            <div class="col-md-6">
                <label for="status" class="form-label">Status *</label>
                <select name="status" id="status" class="form-select" required>
                    <option value="">-- Select --</option>
                    <option value="Active" {{ old('status') == 'Active' ? 'selected' : '' }}>Active</option>
                    <option value="Inactive" {{ old('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
        </div>
        <div class="mt-4 d-flex justify-content-end">
            <button type="reset" class="btn btn-outline-secondary me-2">Reset</button>
            <button type="submit" class="btn btn-success">Save Series Sequence</button>
        </div>
    </form>
</div>
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('seriesSequenceForm');

    const rules = {
        series_name: { required: true, maxLength: 50, pattern: /^[A-Za-z\s]+$/ },
        start_series_code: { required: true, maxLength: 30 },
        end_series_code: { required: true, maxLength: 30 },
        number_of_digits: { required: true, min: 1 },
        current_sequence: { required: false, min: 0 },
        status: { required: true }
    };

    function showError(input, message) {
        input.classList.add('is-invalid');
        let container = input.closest('.col-md-6');
        let errorEl = container.querySelector('.invalid-feedback');
        if (!errorEl) {
            errorEl = document.createElement('div');
            errorEl.className = 'invalid-feedback';
            container.appendChild(errorEl);
        }
        errorEl.textContent = message;
    }

    function clearError(input) {
        input.classList.remove('is-invalid');
        let container = input.closest('.col-md-6');
        let errorEl = container.querySelector('.invalid-feedback');
        if (errorEl) errorEl.textContent = '';
    }

    function validateInput(input) {
        const rule = rules[input.name];
        if (!rule) return true;

        clearError(input);
        const val = input.value.trim();

        if (rule.required && !val) {
            showError(input, 'This field is required.');
            return false;
        }
        if (rule.maxLength && val.length > rule.maxLength) {
            showError(input, `Maximum length is ${rule.maxLength} characters.`);
            return false;
        }
        if (rule.pattern && val && !rule.pattern.test(val)) {
            showError(input, 'Invalid characters.');
            return false;
        }
        if (rule.min && val !== '' && Number(val) < rule.min) {
            showError(input, `Minimum value is ${rule.min}.`);
            return false;
        }
        return true;
    }

    form.querySelectorAll('input, select').forEach(input => {
        input.addEventListener('blur', () => validateInput(input));
    });

    form.addEventListener('submit', e => {
        let valid = true;
        Object.keys(rules).forEach(name => {
            let input = form.elements[name];
            if (input && !validateInput(input)) valid = false;
        });

        if (!valid) {
            e.preventDefault();
            alert('Please fix all errors before submitting.');
        }
    });

    form.querySelector('button[type=reset]').addEventListener('click', () => {
        form.querySelectorAll('.is-invalid').forEach(el => clearError(el));
    });
});
</script>
@endpush
