@extends('dashboard')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold">Add Personnel</h2>
        <a href="{{ route('personnel.index') }}" class="btn btn-secondary">
            <i class="fa fa-arrow-left me-2"></i> Back to List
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

    <form action="{{ route('personnel.store') }}" method="POST" enctype="multipart/form-data" id="personnelForm" novalidate>
        @csrf

        <div class="row g-3">
            <div class="col-md-6">
                <label for="first_name" class="form-label">First Name *</label>
                <input type="text" name="first_name" id="first_name" class="form-control" maxlength="50" value="{{ old('first_name') }}" required>
            </div>

            <div class="col-md-6">
                <label for="last_name" class="form-label">Last Name</label>
                <input type="text" name="last_name" id="last_name" class="form-control" maxlength="50" value="{{ old('last_name') }}">
            </div>

            <div class="col-md-6">
                <label for="email" class="form-label">Email *</label>
                <input type="email" name="email" id="email" class="form-control" maxlength="100" value="{{ old('email') }}" required>
            </div>

            <div class="col-md-6">
                <label for="mobile" class="form-label">Mobile Number *</label>
                <input type="text" name="mobile" id="mobile" class="form-control" maxlength="10" value="{{ old('mobile') }}" required>
            </div>

            <div class="col-md-4">
                <label for="gender" class="form-label">Gender *</label>
                <select name="gender" id="gender" class="form-select" required>
                    <option value="">Select Gender</option>
                    <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                    <option value="Other" {{ old('gender') == 'Other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>

            <div class="col-md-4">
                <label for="dob" class="form-label">Date of Birth *</label>
                <input type="date" name="dob" id="dob" class="form-control" value="{{ old('dob') }}" required>
            </div>

            <div class="col-md-4">
                <label for="marital_status" class="form-label">Marital Status *</label>
                <select name="marital_status" id="marital_status" class="form-select" required>
                    <option value="">Select Status</option>
                    <option value="Married" {{ old('marital_status') == 'Married' ? 'selected' : '' }}>Married</option>
                    <option value="Bachelor" {{ old('marital_status') == 'Bachelor' ? 'selected' : '' }}>Bachelor</option>
                </select>
            </div>

            <div class="col-md-6">
                <label for="department" class="form-label">Department *</label>
                <input type="text" name="department" id="department" class="form-control" maxlength="100" value="{{ old('department') }}" required>
            </div>

            <div class="col-md-6">
                <label for="section" class="form-label">Section *</label>
                <input type="text" name="section" id="section" class="form-control" maxlength="100" value="{{ old('section') }}" required>
            </div>

            <div class="col-md-6">
                <label for="designation" class="form-label">Designation *</label>
                <input type="text" name="designation" id="designation" class="form-control" maxlength="100" value="{{ old('designation') }}" required>
            </div>

            <div class="col-md-6">
                <label for="date_of_appointment" class="form-label">Date of Appointment *</label>
                <input type="date" name="date_of_appointment" id="date_of_appointment" class="form-control" value="{{ old('date_of_appointment') }}" required>
            </div>

            <div class="col-md-6">
                <label for="date_of_separation" class="form-label">Date of Separation</label>
                <input type="date" name="date_of_separation" id="date_of_separation" class="form-control" value="{{ old('date_of_separation') }}">
            </div>

            <div class="col-md-6">
                <label for="photo" class="form-label">Photo</label>
                <input type="file" name="photo" id="photo" class="form-control" accept="image/*">
            </div>

            <div class="col-md-6">
                <label for="id_proof_title" class="form-label">ID Proof Title</label>
                <input type="text" name="id_proof_title" id="id_proof_title" class="form-control" value="{{ old('id_proof_title') }}">
            </div>
            
            <div class="col-md-6">
                <label for="id_proof_file" class="form-label">ID Proof File</label>
                <input type="file" name="id_proof_file" id="id_proof_file" class="form-control" accept="image/*,application/pdf">
            </div>

            <div class="col-md-6">
                <label for="status" class="form-label">Status *</label>
                <select name="status" id="status" class="form-select" required>
                    <option value="">Select Status</option>
                    <option value="Active" {{ old('status') == 'Active' ? 'selected' : '' }}>Active</option>
                    <option value="Inactive" {{ old('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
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
    const form = document.getElementById('personnelForm');

    // Helper to show error message
    function showError(input, message) {
        input.classList.add('is-invalid');
        let formGroup = input.closest('.col-md-6, .col-md-4, .col-md-8');
        if (!formGroup) formGroup = input.parentNode;
        
        let errorEl = formGroup.querySelector('.invalid-feedback');
        if (!errorEl) {
            errorEl = document.createElement('div');
            errorEl.className = 'invalid-feedback';
            formGroup.appendChild(errorEl);
        }
        errorEl.textContent = message;
    }

    // Helper to clear error message
    function clearError(input) {
        input.classList.remove('is-invalid');
        let formGroup = input.closest('.col-md-6, .col-md-4, .col-md-8');
        if (!formGroup) formGroup = input.parentNode;

        let errorEl = formGroup.querySelector('.invalid-feedback');
        if (errorEl) errorEl.textContent = '';
    }

    // Validation rules
    const rules = {
        first_name: [
            { validate: val => val.trim() !== '', message: 'First Name is required.' },
            { validate: val => /^[A-Za-z\s]+$/.test(val), message: 'Only alphabets and spaces allowed.' },
            { validate: val => !/(.)\1{2,}/.test(val), message: 'Too many repeated characters.' },
            { validate: val => val.length <= 50, message: 'Maximum 50 characters allowed.' }
        ],
        last_name: [
            { validate: val => val === '' || /^[A-Za-z\s]+$/.test(val), message: 'Only alphabets and spaces allowed.' },
            { validate: val => !/(.)\1{2,}/.test(val), message: 'Too many repeated characters.' },
            { validate: val => val.length <= 50, message: 'Maximum 50 characters allowed.' }
        ],
        email: [
            { validate: val => val.trim() !== '', message: 'Email is required.' },
            { validate: val => /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(val), message: 'Invalid email format.' },
            { validate: val => val.length <= 100, message: 'Maximum 100 characters allowed.' }
        ],
        mobile: [
            { validate: val => val.trim() !== '', message: 'Mobile number is required.' },
            { validate: val => /^[6-9]\d{9}$/.test(val), message: 'Mobile must be 10 digits, start with 6-9.' }
        ],
        gender: [
            { validate: val => val !== '', message: 'Gender is required.' }
        ],
        dob: [
            { validate: val => val !== '', message: 'Date of Birth is required.' },
            { validate: val => !isNaN(Date.parse(val)) && new Date(val) <= new Date(), message: 'DOB must be a valid past date.' }
        ],
        marital_status: [
            { validate: val => val !== '', message: 'Marital Status is required.' }
        ],
        department: [
            { validate: val => val.trim() !== '', message: 'Department is required.' },
            { validate: val => val.length <= 100, message: 'Maximum 100 characters allowed.' }
        ],
        section: [
            { validate: val => val.trim() !== '', message: 'Section is required.' },
            { validate: val => val.length <= 100, message: 'Maximum 100 characters allowed.' }
        ],
        designation: [
            { validate: val => val.trim() !== '', message: 'Designation is required.' },
            { validate: val => /^[A-Za-z0-9\s\.\,\(\)\-]+$/.test(val), message: 'Invalid characters in designation.' },
            { validate: val => val.length <= 100, message: 'Maximum 100 characters allowed.' }
        ],
        date_of_appointment: [
            { validate: val => val !== '', message: 'Date of Appointment is required.' },
            { validate: val => !isNaN(Date.parse(val)) && new Date(val) <= new Date(), message: 'Date must be in the past or today.' }
        ],
        date_of_separation: [
            { 
                validate: (val, all) => val === '' || ( !isNaN(Date.parse(val)) && (new Date(val) >= new Date(all.date_of_appointment.value)) ), 
                message: 'Date of Separation must be after or same as Date of Appointment.' 
            }
        ],
        status: [
            { validate: val => val !== '', message: 'Status is required.' }
        ],
        photo: [
            { validate: file => file.files.length === 0 || ['image/jpeg', 'image/png', 'image/jpg'].includes(file.files[0].type), message: 'Photo must be JPG or PNG.' },
            { validate: file => file.files.length === 0 || file.files.size <= 2 * 1024 * 1024, message: 'Photo size must be <= 2MB.' }
        ],
        id_proof_file: [
            { validate: file => file.files.length === 0 || ['image/jpeg', 'image/png', 'image/jpg', 'application/pdf'].includes(file.files.type), message: 'ID Proof must be JPG, PNG or PDF.' },
            { validate: file => file.files.length === 0 || file.files.size <= 2 * 1024 * 1024, message: 'ID Proof size must be <= 2MB.' }
        ]
    };

    function validateField(input) {
        if (!(input.name in rules)) return true;

        clearError(input);
        let val = input.type === 'file' ? input : input.value.trim();
        let allInputs = input.form.elements; // for cross-field validation

        for (const rule of rules[input.name]) {
            const isValid = rule.validate(val, allInputs);
            if (!isValid) {
                showError(input, rule.message);
                return false;
            }
        }
        return true;
    }

    // Attach blur event for live validation
    form.querySelectorAll('input, select').forEach(input => {
        input.addEventListener('blur', () => validateField(input));
    });

    // Validate entire form on submit
    form.addEventListener('submit', e => {
        let valid = true;
        Object.keys(rules).forEach(name => {
            let input = form.elements[name];
            if (input && !validateField(input)) valid = false;
        });
        if (!valid) {
            e.preventDefault();
            alert('Please fix all errors before submitting.');
        }
    });

    // Clear validation on reset
    form.querySelector('button[type=reset]').addEventListener('click', () => {
        form.querySelectorAll('.is-invalid').forEach(el => {
            el.classList.remove('is-invalid');
            const f = el.closest('.col-md-6, .col-md-4, .col-md-8').querySelector('.invalid-feedback');
            if (f) f.textContent = '';
        });
    });
});
</script>
@endpush
