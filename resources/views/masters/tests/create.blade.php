@extends('dashboard')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between mb-3">
        <h2 class="fw-bold">Add Test</h2>
        <a href="{{ route('test-masters.index') }}" class="btn btn-secondary">
            <i class="fa fa-arrow-left me-2"></i> Back
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('test-masters.store') }}" id="testMasterForm" novalidate>
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label for="test_type" class="form-label">Test Type *</label>
                <input type="text" name="test_type" id="test_type" class="form-control" maxlength="50" required value="{{ old('test_type') }}">
            </div>

            <div class="col-md-6">
                <label for="test_short_code" class="form-label">Test Short Code *</label>
                <input type="text" name="test_short_code" id="test_short_code" class="form-control" maxlength="15" required value="{{ old('test_short_code') }}">
            </div>

            <div class="col-md-6">
                <label for="test_duration_days" class="form-label">Duration (Days) *</label>
                <input type="number" name="test_duration_days" id="test_duration_days" class="form-control" min="1" required value="{{ old('test_duration_days') }}">
            </div>

            <div class="col-md-6">
                <label for="ista_method_reference" class="form-label">ISTA Method Reference *</label>
                <input type="text" name="ista_method_reference" id="ista_method_reference" class="form-control" maxlength="80" required value="{{ old('ista_method_reference') }}">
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
            <button type="submit" class="btn btn-success">Save Test</button>
        </div>
    </form>
</div>
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('testMasterForm');
    const validations = {
        test_type: {
            required: true,
            pattern: /^[A-Za-z\s]+$/,
            maxLength: 50
        },
        test_short_code: {
            required: true,
            pattern: /^[A-Za-z0-9]+$/,
            maxLength: 15
        },
        test_duration_days: {
            required: true,
            min: 1
        },
        ista_method_reference: {
            required: true,
            pattern: /^[A-Za-z0-9\s\-\/:]+$/,
            maxLength: 80
        },
        status: {
            required: true
        }
    };

    function showError(input, message) {
        input.classList.add('is-invalid');
        let container = input.closest('.col-md-6');
        let error = container.querySelector('.invalid-feedback');
        if (!error) {
            error = document.createElement('div');
            error.className = 'invalid-feedback';
            container.appendChild(error);
        }
        error.textContent = message;
    }

    function clearError(input) {
        input.classList.remove('is-invalid');
        let container = input.closest('.col-md-6');
        let error = container.querySelector('.invalid-feedback');
        if (error) error.textContent = '';
    }

    function validateInput(input) {
        const rules = validations[input.name];
        if (!rules) return true;

        clearError(input);
        let val = input.value.trim();

        if (rules.required && !val) {
            showError(input, 'This field is required.');
            return false;
        }

        if (rules.pattern && !rules.pattern.test(val)) {
            showError(input, 'Invalid format.');
            return false;
        }

        if (rules.maxLength && val.length > rules.maxLength) {
            showError(input, `Max length is ${rules.maxLength} characters.`);
            return false;
        }

        if (rules.min && Number(val) < rules.min) {
            showError(input, `Value must be at least ${rules.min}.`);
            return false;
        }

        return true;
    }

    form.querySelectorAll('input, select').forEach(input => {
        input.addEventListener('blur', () => validateInput(input));
    });

    form.addEventListener('submit', function (e) {
        let valid = true;
        Object.keys(validations).forEach(name => {
            const input = form.elements[name];
            if (input && !validateInput(input)) valid = false;
        });
        if (!valid) {
            e.preventDefault();
            alert('Please fix the errors before submitting.');
        }
    });

    form.querySelector('button[type="reset"]').addEventListener('click', () => {
        form.querySelectorAll('.is-invalid').forEach(el => clearError(el));
    });
});
</script>
@endpush
