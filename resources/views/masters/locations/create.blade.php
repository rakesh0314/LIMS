@extends('dashboard')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between mb-3">
        <h2 class="fw-bold">Add Location</h2>
        <a href="{{ route('location-masters.index') }}" class="btn btn-secondary">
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

    <form action="{{ route('location-masters.store') }}" method="POST" id="locationForm" novalidate>
        @csrf
        <div class="row g-3">
            <div class="col-md-4">
                <label for="state" class="form-label">State *</label>
                <input type="text" name="state" id="state" class="form-control" maxlength="100" required value="{{ old('state') }}">
            </div>
            <div class="col-md-4">
                <label for="district" class="form-label">District *</label>
                <input type="text" name="district" id="district" class="form-control" maxlength="100" required value="{{ old('district') }}">
            </div>
            <div class="col-md-4">
                <label for="tehsil" class="form-label">Tehsil *</label>
                <input type="text" name="tehsil" id="tehsil" class="form-control" maxlength="100" required value="{{ old('tehsil') }}">
            </div>
            <div class="col-md-4">
                <label for="location_name" class="form-label">Location Name *</label>
                <input type="text" name="location_name" id="location_name" class="form-control" maxlength="50" required value="{{ old('location_name') }}">
            </div>
            <div class="col-md-4">
                <label for="pin_code" class="form-label">PIN Code *</label>
                <input type="text" name="pin_code" id="pin_code" class="form-control" maxlength="6" required value="{{ old('pin_code') }}">
            </div>
            <div class="col-md-4">
                <label for="status" class="form-label">Status *</label>
                <select name="status" id="status" class="form-select" required>
                    <option value="">-- Select --</option>
                    <option value="Active" {{ old('status')=='Active' ? 'selected' : '' }}>Active</option>
                    <option value="Inactive" {{ old('status')=='Inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
        </div>

        <div class="mt-4 d-flex justify-content-end">
            <button type="reset" class="btn btn-outline-secondary me-2">Reset</button>
            <button type="submit" class="btn btn-success">Save Location</button>
        </div>
    </form>
</div>
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('locationForm');
    const rules = {
        state: { required: true, maxLength: 100 },
        district: { required: true, maxLength: 100 },
        tehsil: { required: true, maxLength: 100 },
        location_name: { required: true, maxLength: 50, pattern: /^[A-Za-z\s]+$/ },
        pin_code: { required: true, maxLength: 6, pattern: /^\d{6}$/, blacklist: ['000000','111111','222222','333333','444444','555555','666666','777777','888888','999999'] },
        status: { required: true }
    };

    function showError(input, message) {
        input.classList.add('is-invalid');
        const cont = input.closest('.col-md-4');
        let error = cont.querySelector('.invalid-feedback');
        if (!error) {
            error = document.createElement('div');
            error.className = 'invalid-feedback';
            cont.appendChild(error);
        }
        error.textContent = message;
    }

    function clearError(input) {
        input.classList.remove('is-invalid');
        const cont = input.closest('.col-md-4');
        let error = cont.querySelector('.invalid-feedback');
        if (error) error.textContent = '';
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
            showError(input, `Cannot be longer than ${rule.maxLength} characters.`);
            return false;
        }

        if (rule.pattern && val && !rule.pattern.test(val)) {
            showError(input, 'Invalid format.');
            return false;
        }

        if (rule.blacklist && rule.blacklist.includes(val)) {
            showError(input, 'Invalid PIN code.');
            return false;
        }

        return true;
    }

    form.querySelectorAll('input, select').forEach(input => {
        input.addEventListener('blur', () => validateInput(input));
    });

    form.addEventListener('submit', e => {
        let isValid = true;
        Object.keys(rules).forEach(name => {
            const input = form.elements[name];
            if (input && !validateInput(input)) isValid = false;
        });
        if (!isValid) {
            e.preventDefault();
            alert('Please fix the errors before submitting.');
        }
    });

    form.querySelector('button[type=reset]').addEventListener('click', () => {
        form.querySelectorAll('.is-invalid').forEach(el => clearError(el));
    });
});
</script>
@endpush
