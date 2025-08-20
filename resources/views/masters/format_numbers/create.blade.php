@extends('dashboard')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between mb-3">
        <h2 class="fw-bold">Add Format Number</h2>
        <a href="{{ route('format-number-masters.index') }}" class="btn btn-secondary">
            <i class="fa fa-arrow-left me-2"></i>Back
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger"><ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul></div>
    @endif

    <form action="{{ route('format-number-masters.store') }}" method="POST" id="formatNumberForm" novalidate>
        @csrf
        <div class="row g-3">
            <div class="col-md-4">
                <label for="format_type" class="form-label">Format Type *</label>
                <input type="text" name="format_type" id="format_type" class="form-control" maxlength="50" required value="{{ old('format_type') }}">
            </div>

            <div class="col-md-4">
                <label for="format_number" class="form-label">Format Number *</label>
                <input type="text" name="format_number" id="format_number" class="form-control" maxlength="30" required value="{{ old('format_number') }}">
            </div>

            <div class="col-md-4">
                <label for="format_title" class="form-label">Format Title *</label>
                <input type="text" name="format_title" id="format_title" class="form-control" maxlength="100" required value="{{ old('format_title') }}">
            </div>
          
            <div class="col-md-4">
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
            <button type="submit" class="btn btn-success">Save Format Number</button>
        </div>
    </form>
</div>
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('formatNumberForm');

    const validations = {
        format_type: { required: true, maxLength: 50, pattern: /^[A-Za-z\s]+$/ },
        format_number: { required: true, maxLength: 30, pattern: /^[A-Za-z0-9]+$/ },
        format_title: { required: true, maxLength: 100, pattern: /^[A-Za-z\s]+$/ },
        status: { required: true }
    };

    function showError(input, message) {
        input.classList.add('is-invalid');
        const container = input.closest('.col-md-4');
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
        const container = input.closest('.col-md-4');
        const errorEl = container.querySelector('.invalid-feedback');
        if (errorEl) errorEl.textContent = '';
    }

    function validateField(input) {
        const rules = validations[input.name];
        if (!rules) return true;

        clearError(input);
        const val = input.value.trim();

        if (rules.required && !val) {
            showError(input, 'This field is required.');
            return false;
        }

        if (rules.maxLength && val.length > rules.maxLength) {
            showError(input, `Maximum length is ${rules.maxLength} characters.`);
            return false;
        }

        if (rules.pattern && val && !rules.pattern.test(val)) {
            showError(input, 'Invalid characters.');
            return false;
        }

        return true;
    }

    form.querySelectorAll('input, select').forEach(input => {
        input.addEventListener('blur', () => validateField(input));
    });

    form.addEventListener('submit', e => {
        let valid = true;
        Object.keys(validations).forEach(name => {
            const input = form.elements[name];
            if (input && !validateField(input)) valid = false;
        });

        if (!valid) {
            e.preventDefault();
            alert('Please fix errors before submitting.');
        }
    });

    form.querySelector('button[type=reset]').addEventListener('click', () => {
        form.querySelectorAll('.is-invalid').forEach(el => clearError(el));
    });
});
</script>
@endpush
