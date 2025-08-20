@extends('dashboard')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between mb-3">
        <h2 class="fw-bold">Add RNR Master</h2>
        <a href="{{ route('rnr-masters.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger"><ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach    
        </ul></div>
    @endif

    <form action="{{ route('rnr-masters.store') }}" method="POST" id="rnrForm" novalidate>
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label for="role_name" class="form-label">Role Name *</label>
                <input type="text" name="role_name" id="role_name" class="form-control" maxlength="100" required value="{{ old('role_name') }}">
            </div>
            <div class="col-md-6">
                <label for="number_of_appointments" class="form-label">No. of Appointments *</label>
                <input type="number" name="number_of_appointments" id="number_of_appointments" class="form-control" required min="1" value="{{ old('number_of_appointments') }}">
            </div>
            <div class="col-md-6">
                <label for="from_date" class="form-label">From Date *</label>
                <input type="date" name="from_date" id="from_date" class="form-control" required value="{{ old('from_date') }}">
            </div>
            <div class="col-md-6">
                <label for="department_id" class="form-label">Department ID *</label>
                <input type="number" name="department_id" id="department_id" class="form-control" required min="1" value="{{ old('department_id') }}">
            </div>
            <div class="col-md-6">
                <label for="section_id" class="form-label">Section ID *</label>
                <input type="number" name="section_id" id="section_id" class="form-control" required min="1" value="{{ old('section_id') }}">
            </div>
            <div class="col-md-6">
                <label for="reporting_to" class="form-label">Reporting To *</label>
                <input type="text" name="reporting_to" id="reporting_to" class="form-control" maxlength="100" required value="{{ old('reporting_to') }}">
            </div>
            <div class="col-md-6">
                <label for="status" class="form-label">Status *</label>
                <select name="status" id="status" class="form-select" required>
                    <option value="">-- Select --</option>
                    <option {{ old('status') == 'Active' ? 'selected' : '' }} value="Active">Active</option>
                    <option {{ old('status') == 'Inactive' ? 'selected' : '' }} value="Inactive">Inactive</option>
                </select>
            </div>
        </div>
        <div class="mt-4 d-flex justify-content-end">
            <button type="reset" class="btn btn-secondary me-2">Reset</button>
            <button type="submit" class="btn btn-success">Save</button>
        </div>
    </form>
</div>
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('rnrForm');
    const validationRules = {
        role_name: {
            required: true,
            pattern: /^[A-Za-z\s,.\-\/@#()]+$/,
            maxLength: 100,
            repeatedCharLimit: 2,
        },
        number_of_appointments: {
            required: true,
            min: 1,
        },
        from_date: {
            required: true,
            dateNotFuture: true,
        },
        department_id: {
            required: true,
            min: 1,
        },
        section_id: {
            required: true,
            min:1,
        },
        reporting_to: {
            required: true,
            maxLength: 100,
            pattern: /^[A-Za-z\s]+$/,
        },
        status: {
            required: true,
        },
    };

    function showError(input, message) {
        input.classList.add('is-invalid');
        let formGroup = input.closest('.col-md-6');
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
        let formGroup = input.closest('.col-md-6');
        let errorEl = formGroup.querySelector('.invalid-feedback');
        if (errorEl) {
            errorEl.textContent = '';
        }
    }

    function hasRepeatedChars(value, limit) {
        const regex = new RegExp(`(.)\\1{${limit},}`);
        return regex.test(value);
    }

    function isValidDate(value) {
        return !isNaN(Date.parse(value));
    }

    function isDateNotFuture(value) {
        return new Date(value) <= new Date();
    }

    function validateField(input) {
        const rules = validationRules[input.name];
        if (!rules) return true;

        clearError(input);
        const value = input.value.trim();

        if (rules.required && !value) {
            showError(input, 'This field is required.');
            return false;
        }

        if (rules.maxLength && value.length > rules.maxLength) {
            showError(input, `Maximum length is ${rules.maxLength} characters.`);
            return false;
        }

        if (rules.pattern && !rules.pattern.test(value) && value) {
            showError(input, 'Invalid characters detected.');
            return false;
        }

        if (rules.repeatedCharLimit && hasRepeatedChars(value, rules.repeatedCharLimit)) {
            showError(input, 'Too many repeated characters.');
            return false;
        }

        if (rules.min && Number(value) < rules.min) {
            showError(input, `Minimum value is ${rules.min}.`);
            return false;
        }

        if (rules.dateNotFuture && !isDateNotFuture(value)) {
            showError(input, 'Date cannot be in the future.');
            return false;
        }
        return true;
    }

    form.querySelectorAll('input, select, textarea').forEach(input => {
        input.addEventListener('blur', () => validateField(input));
    });

    form.addEventListener('submit', function (e) {
        let isValid = true;
        Object.keys(validationRules).forEach(key => {
            const input = form.elements[key];
            if (input && !validateField(input)) {
                isValid = false;
            }
        });
        if (!isValid) {
            e.preventDefault();
            alert('Please fix the errors before submitting the form.');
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
