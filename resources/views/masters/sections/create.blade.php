@extends('dashboard')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between mb-3">
        <h2 class="fw-bold">Add Section</h2>
        <a href="{{ route('section-masters.index') }}" class="btn btn-secondary">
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

    <form action="{{ route('section-masters.store') }}" method="POST" id="sectionForm" novalidate>
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label for="section_name" class="form-label">Section Name *</label>
                <input type="text" name="section_name" id="section_name" class="form-control" maxlength="100" required value="{{ old('section_name') }}">
            </div>
            <div class="col-md-6">
                <label for="section_code" class="form-label">Section Code *</label>
                <input type="text" name="section_code" id="section_code" class="form-control" maxlength="20" required value="{{ old('section_code') }}">
            </div>
            <div class="col-md-6">
                <label for="lab_location" class="form-label">Lab Location *</label>
                <input type="text" name="lab_location" id="lab_location" class="form-control" maxlength="100" required value="{{ old('lab_location') }}">
            </div>
            <div class="col-md-6">
                <label for="department" class="form-label">Department *</label>
                <input type="text" name="department" id="department" class="form-control" maxlength="100" required value="{{ old('department') }}">
            </div>
            <div class="col-md-6">
                <label for="section_incharge" class="form-label">Section Incharge *</label>
                <input type="text" name="section_incharge" id="section_incharge" class="form-control" maxlength="100" required value="{{ old('section_incharge') }}">
            </div>
            <div class="col-md-6">
                <label for="section_location" class="form-label">Section Location *</label>
                <input type="text" name="section_location" id="section_location" class="form-control" maxlength="100" required value="{{ old('section_location') }}">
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
            <button type="submit" class="btn btn-success">Save Section</button>
        </div>
    </form>
</div>
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('sectionForm');
    const rules = {
        section_name: { required: true, maxLength: 100, pattern: /^[A-Za-z\s]+$/ },
        section_code: { required: true, maxLength: 20, pattern: /^[A-Za-z0-9]+$/ },
        lab_location: { required: true, maxLength: 100 },
        department: { required: true, maxLength: 100 },
        section_incharge: { required: true, maxLength: 100 },
        section_location: { required: true, maxLength: 100 },
        status: { required: true }
    };

    function showError(input, message) {
        input.classList.add('is-invalid');
        const container = input.closest('.col-md-6');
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
        const container = input.closest('.col-md-6');
        const errorEl = container.querySelector('.invalid-feedback');
        if (errorEl) errorEl.textContent = '';
    }

    function validateField(input) {
        const ruleset = rules[input.name];
        if (!ruleset) return true;
        clearError(input);
        let val = input.value.trim();

        if (ruleset.required && !val) {
            showError(input, 'This field is required.');
            return false;
        }
        if (ruleset.maxLength && val.length > ruleset.maxLength) {
            showError(input, `Must be at most ${ruleset.maxLength} characters.`);
            return false;
        }
        if (ruleset.pattern && val && !ruleset.pattern.test(val)) {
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
        Object.keys(rules).forEach(name => {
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
