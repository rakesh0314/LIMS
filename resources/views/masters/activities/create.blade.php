@extends('dashboard')

@section('content')
<div class="container-fluid">
    <div class="mb-3 d-flex justify-content-between align-items-center">
        <h2 class="fw-bold">Add Activity</h2>
        <a href="{{ route('activity-masters.index') }}" class="btn btn-secondary">
            <i class="fa fa-arrow-left me-2"></i>Back
        </a>
    </div>

    @if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('activity-masters.store') }}" method="POST" id="activityForm" novalidate>
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label for="role_id" class="form-label">Role *</label>
                <select name="role_id" id="role_id" class="form-select" required>
                    <option value="">-- Select Role --</option>
                    @foreach($roles as $role)
                    <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                        {{ $role->role_title }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label for="activity_title" class="form-label">Activity Title *</label>
                <input type="text" name="activity_title" id="activity_title" class="form-control" maxlength="100" value="{{ old('activity_title') }}" required>
            </div>
            <div class="col-md-6">
                <label for="status" class="form-label">Status *</label>
                <select name="status" id="status" class="form-select" required>
                    <option value="">-- Select Status --</option>
                    <option value="Active" {{ old('status') == 'Active' ? 'selected' : '' }}>Active</option>
                    <option value="Inactive" {{ old('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
        </div>
        <div class="mt-4 d-flex justify-content-end">
            <button type="reset" class="btn btn-outline-secondary me-2">Reset</button>
            <button type="submit" class="btn btn-success">Submit</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('activityForm');

    function showError(input, message) {
        input.classList.add('is-invalid');
        let group = input.closest('.col-md-6');
        let errorEl = group.querySelector('.invalid-feedback');
        if (!errorEl) {
            errorEl = document.createElement('div');
            errorEl.className = 'invalid-feedback';
            group.appendChild(errorEl);
        }
        errorEl.textContent = message;
    }

    function clearError(input) {
        input.classList.remove('is-invalid');
        let group = input.closest('.col-md-6');
        let errorEl = group.querySelector('.invalid-feedback');
        if (errorEl) errorEl.textContent = '';
    }

    const validations = {
        role_id: [
            { validate: v => v.trim() !== '', message: 'Role selection is required.' }
        ],
        activity_title: [
            { validate: v => v.trim() !== '', message: 'Activity Title is required.' },
            { validate: v => /^[A-Za-z\s\.]+$/.test(v), message: 'Only alphabets, spaces, and dot(.) allowed.' },
            { validate: v => !/(.)\1{2,}/.test(v), message: 'Too many repeated characters.' },
            { validate: v => v.length <= 100, message: 'Maximum 100 characters allowed.' }
        ],
        status: [
            { validate: v => v.trim() !== '', message: 'Status is required.' }
        ]
    };

    function validateField(input) {
        if (!(input.name in validations)) return true;
        clearError(input);
        const val = input.value;
        for (const rule of validations[input.name]) {
            if (!rule.validate(val)) {
                showError(input, rule.message);
                return false;
            }
        }
        return true;
    }

    form.querySelectorAll('input, select').forEach(input => {
        input.addEventListener('blur', () => validateField(input));
    });

    form.addEventListener('submit', (e) => {
        let valid = true;
        Object.keys(validations).forEach(name => {
            const input = form.elements[name];
            if (input && !validateField(input)) valid = false;
        });
        if (!valid) {
            e.preventDefault();
            alert('Please fix errors before submitting the form.');
        }
    });

    form.querySelector('button[type=reset]').addEventListener('click', () => {
        form.querySelectorAll('.is-invalid').forEach(el => {
            clearError(el);
        });
    });
});
</script>
@endpush
