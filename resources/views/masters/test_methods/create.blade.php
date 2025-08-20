@extends('dashboard')

@section('content')
<div class="container-fluid">
    <div class="mb-3 d-flex justify-content-between align-items-center">
        <h2 class="fw-bold">Add Test Method</h2>
        <a href="{{ route('test-method-masters.index') }}" class="btn btn-secondary">
            <i class="fa fa-arrow-left me-2"></i>Back
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger"><ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul></div>
    @endif

    <form method="POST" action="{{ route('test-method-masters.store') }}" id="testMethodForm" novalidate>
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label for="test_name" class="form-label">Test Name *</label>
                <input type="text" name="test_name" id="test_name" class="form-control" maxlength="50" required value="{{ old('test_name') }}">
            </div>
            <div class="col-md-6">
                <label for="test_method" class="form-label">Test Method *</label>
                <input type="text" name="test_method" id="test_method" class="form-control" maxlength="100" required value="{{ old('test_method') }}">
            </div>
            <div class="col-12">
                <label for="test_method_steps" class="form-label">Test Method Steps *</label>
                <textarea name="test_method_steps" id="test_method_steps" rows="5" class="form-control" required>{{ old('test_method_steps') }}</textarea>
            </div>
            <div class="col-md-6">
                <label for="temperature" class="form-label">Temperature (if required)</label>
                <input type="number" step="0.01" name="temperature" id="temperature" class="form-control" value="{{ old('temperature') }}">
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
            <button type="submit" class="btn btn-success">Save</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('testMethodForm');
    const validations = {
        test_name: { required: true, maxLength: 50 },
        test_method: { required: true, maxLength: 100 },
        test_method_steps: { required: true },
        temperature: { required: false, numeric: true },
        status: { required: true }
    };

    function showError(input, msg) {
        input.classList.add('is-invalid');
        let container = input.closest('.col-md-6, .col-12');
        let errorEl = container.querySelector('.invalid-feedback');
        if (!errorEl) {
            errorEl = document.createElement('div');
            errorEl.className = 'invalid-feedback';
            container.appendChild(errorEl);
        }
        errorEl.textContent = msg;
    }

    function clearError(input) {
        input.classList.remove('is-invalid');
        let container = input.closest('.col-md-6, .col-12');
        let errorEl = container.querySelector('.invalid-feedback');
        if (errorEl) errorEl.textContent = '';
    }

    function validateField(input) {
        const rules = validations[input.name];
        if (!rules) return true;
        clearError(input);

        let val = input.value.trim();

        if (rules.required && val === '') {
            showError(input, 'This field is required.');
            return false;
        }

        if (rules.maxLength && val.length > rules.maxLength) {
            showError(input, `Max length is ${rules.maxLength} characters.`);
            return false;
        }

        if (rules.numeric && val !== '' && isNaN(val)) {
            showError(input, 'Must be a valid number.');
            return false;
        }

        return true;
    }

    form.querySelectorAll('input, textarea, select').forEach(input => {
        input.addEventListener('blur', () => validateField(input));
    });

    form.addEventListener('submit', e => {
        let valid = true;
        Object.keys(validations).forEach(name => {
            let input = form.elements[name];
            if (input && !validateField(input)) valid = false;
        });
        if (!valid) {
            e.preventDefault();
            alert('Please fix validation errors before submitting.');
        }
    });

    form.querySelector('button[type=reset]').addEventListener('click', () => {
        form.querySelectorAll('.is-invalid').forEach(el => clearError(el));
    });
});
</script>
@endpush
