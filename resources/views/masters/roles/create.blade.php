@extends('dashboard')

@section('content')
<div class="container-fluid">
    <div class="mb-3 d-flex justify-content-between">
        <h2 class="fw-bold">Add Role Title</h2>
        <a href="{{ route('role-titles.index') }}" class="btn btn-secondary">
            <i class="fa fa-arrow-left me-2"></i>Back
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul></div>
    @endif

    <form action="{{ route('role-titles.store') }}" method="POST" id="roleTitleForm" novalidate>
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label for="role_title" class="form-label">Role Title *</label>
                <input type="text" name="role_title" id="role_title" class="form-control" maxlength="50" value="{{ old('role_title') }}" required>
            </div>
            <div class="col-md-6">
                <label for="role_code" class="form-label">Role Code *</label>
                <input type="text" name="role_code" id="role_code" class="form-control" maxlength="10" value="{{ old('role_code') }}" required>
            </div>
            <div class="col-12">
                <label for="job_description" class="form-label">Job Description *</label>
                <textarea name="job_description" id="job_description" class="form-control" rows="5" maxlength="1000" required>{{ old('job_description') }}</textarea>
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
            <button type="submit" class="btn btn-success">Save Role Title</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('roleTitleForm');

    function showError(input, message) {
        input.classList.add('is-invalid');
        let formGroup = input.closest('.col-md-6, .col-12');
        let errorEl = formGroup.querySelector('.invalid-feedback');
        if (!errorEl) {
            errorEl = document.createElement('div');
            errorEl.className = 'invalid-feedback';
            formGroup.appendChild(errorEl);
        }
        errorEl.textContent = message;
    }

    function clearError(input) {
        input.classList.remove('is-invalid');
        let formGroup = input.closest('.col-md-6, .col-12');
        let errorEl = formGroup.querySelector('.invalid-feedback');
        if (errorEl) errorEl.textContent = '';
    }

    const rules = {
        role_title: [
            { validate: v => v.trim() !== '', message: 'Role Title is required.' },
            { validate: v => /^[A-Za-z\s,.\-\/@#()]+$/.test(v), message: 'Invalid characters.' },
            { validate: v => !/(.)\1{2,}/.test(v), message: 'Too many repeated characters.' },
            { validate: v => v.length <= 50, message: 'Maximum 50 characters.' }
        ],
        role_code: [
            { validate: v => v.trim() !== '', message: 'Role Code is required.' },
            { validate: v => /^[A-Za-z0-9]+$/.test(v), message: 'Alphanumeric only.' },
            { validate: v => v.length <= 10, message: 'Maximum 10 characters.' },
        ],
        job_description: [
            { validate: v => v.trim() !== '', message: 'Job Description is required.' },
            { validate: v => /^[A-Za-z0-9\s.,\-\/@#()]+$/.test(v), message: 'Invalid characters.' },
            { validate: v => v.length <= 1000, message: 'Maximum 1000 characters.' }
        ],
        status: [
            { validate: v => v.trim() !== '', message: 'Status is required.' }
        ]
    };

    function validateField(input) {
        if (!(input.name in rules)) return true;
        clearError(input);
        const value = input.value;
        for (let rule of rules[input.name]) {
            if (!rule.validate(value)) {
                showError(input, rule.message);
                return false;
            }
        }
        return true;
    }

    form.querySelectorAll('input, textarea, select').forEach(input => {
        input.addEventListener('blur', () => validateField(input));
    });

    form.addEventListener('submit', (e) => {
        let valid = true;
        Object.keys(rules).forEach(name => {
            let input = form.elements[name];
            if (input && !validateField(input)) valid = false;
        });
        if (!valid) {
            e.preventDefault();
            alert('Please fix errors before submitting.');
        }
    });

    form.querySelector('button[type=reset]').addEventListener('click', () => {
        form.querySelectorAll('.is-invalid').forEach(i => {
            clearError(i);
        });
    });
});
</script>
@endpush
