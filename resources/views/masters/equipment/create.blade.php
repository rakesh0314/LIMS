@extends('dashboard')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between mb-3">
        <h2 class="fw-bold">Add Equipment</h2>
        <a href="{{ route('equipment.index') }}" class="btn btn-secondary">
            <i class="fa fa-arrow-left me-2"></i> Back to list
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger"><ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul></div>
    @endif

    <form action="{{ route('equipment.store') }}" method="POST" enctype="multipart/form-data" id="equipmentForm" novalidate>
        @csrf
        <div class="row g-3">

            <div class="col-md-6">
                <label for="equipment_name" class="form-label">Equipment Name *</label>
                <input type="text" name="equipment_name" id="equipment_name" class="form-control" maxlength="100" required value="{{ old('equipment_name') }}">
            </div>

            <div class="col-md-6">
                <label for="equipment_code" class="form-label">Equipment Code (UID) *</label>
                <input type="text" name="equipment_code" id="equipment_code" class="form-control" maxlength="30" required value="{{ old('equipment_code') }}">
            </div>

            <div class="col-md-6">
                <label for="manufacturer_name" class="form-label">Manufacturer Name *</label>
                <input type="text" name="manufacturer_name" id="manufacturer_name" class="form-control" maxlength="100" required value="{{ old('manufacturer_name') }}">
            </div>

            <div class="col-md-6">
                <label for="model_name" class="form-label">Model Name</label>
                <input type="text" name="model_name" id="model_name" class="form-control" maxlength="50" value="{{ old('model_name') }}">
            </div>

            <div class="col-md-6">
                <label for="year_of_make" class="form-label">Year of Make *</label>
                <input type="number" name="year_of_make" id="year_of_make" class="form-control" min="1950" max="{{ date('Y') }}" required value="{{ old('year_of_make') }}">
            </div>

            <div class="col-md-6">
                <label for="range_accuracy" class="form-label">Range & Accuracy of Equipment *</label>
                <input type="text" name="range_accuracy" id="range_accuracy" class="form-control" maxlength="80" required value="{{ old('range_accuracy') }}">
            </div>

            <div class="col-md-12">
                <label for="working_range" class="form-label">Working Range of Equipment *</label>
                <input type="text" name="working_range" id="working_range" class="form-control" maxlength="350" required value="{{ old('working_range') }}">
            </div>

            <div class="col-md-6">
                <label for="last_calibration_date" class="form-label">Last Calibration Date *</label>
                <input type="date" name="last_calibration_date" id="last_calibration_date" class="form-control" max="{{ date('Y-m-d') }}" required value="{{ old('last_calibration_date') }}">
            </div>

            <div class="col-md-6">
                <label for="calibration_due_date" class="form-label">Calibration Due Date *</label>
                <input type="date" name="calibration_due_date" id="calibration_due_date" class="form-control" min="{{ old('last_calibration_date', date('Y-m-d')) }}" required value="{{ old('calibration_due_date') }}">
            </div>

            <div class="col-md-6">
                <label for="calibration_certificate_number" class="form-label">Calibration Certificate Number *</label>
                <input type="text" name="calibration_certificate_number" id="calibration_certificate_number" class="form-control" maxlength="50" required value="{{ old('calibration_certificate_number') }}">
            </div>

            <div class="col-md-6">
                <label for="calibrated_by" class="form-label">Calibrated By *</label>
                <input type="text" name="calibrated_by" id="calibrated_by" class="form-control" maxlength="100" required value="{{ old('calibrated_by') }}">
            </div>

            <div class="col-md-6">
                <label for="calibration_agency_certification_file" class="form-label">Calibration Agency Certification File (JPG, PNG max 2MB)</label>
                <input type="file" name="calibration_agency_certification_file" id="calibration_agency_certification_file" class="form-control" accept=".jpg,.jpeg,.png">
            </div>

            <div class="col-md-6">
                <label for="equipment_picture" class="form-label">Equipment Picture (JPG, PNG max 2MB)</label>
                <input type="file" name="equipment_picture" id="equipment_picture" class="form-control" accept=".jpg,.jpeg,.png">
            </div>

            <div class="col-md-6">
                <label for="warranty_status" class="form-label">Warranty Status *</label>
                <input type="text" name="warranty_status" id="warranty_status" class="form-control" maxlength="50" required value="{{ old('warranty_status') }}">
            </div>

            <div class="col-md-6">
                <label for="maintenance_type" class="form-label">Maintenance Type *</label>
                <select name="maintenance_type" id="maintenance_type" class="form-select" required>
                    <option value="">-- Select --</option>
                    <option value="Preventive" {{ old('maintenance_type') == 'Preventive' ? 'selected' : '' }}>Preventive</option>
                    <option value="Corrective" {{ old('maintenance_type') == 'Corrective' ? 'selected' : '' }}>Corrective</option>
                </select>
            </div>

            <div class="col-md-6">
                <label for="maintenance_frequency" class="form-label">Maintenance Frequency *</label>
                <input type="text" name="maintenance_frequency" id="maintenance_frequency" class="form-control" maxlength="50" required value="{{ old('maintenance_frequency') }}">
            </div>

            <div class="col-md-6">
                <label for="last_maintenance_date" class="form-label">Last Maintenance Date *</label>
                <input type="date" name="last_maintenance_date" id="last_maintenance_date" class="form-control" max="{{ date('Y-m-d') }}" required value="{{ old('last_maintenance_date') }}">
            </div>

            <div class="col-md-6">
                <label for="date_of_incident" class="form-label">Date of Incident</label>
                <input type="date" name="date_of_incident" id="date_of_incident" class="form-control" max="{{ date('Y-m-d') }}" value="{{ old('date_of_incident') }}">
            </div>

            <div class="col-md-6">
                <label for="type" class="form-label">Type *</label>
                <input type="text" name="type" id="type" class="form-control" maxlength="50" required value="{{ old('type') }}">
            </div>

            <div class="col-md-12">
                <label for="description" class="form-label">Description *</label>
                <textarea name="description" id="description" rows="4" class="form-control" maxlength="500" required>{{ old('description') }}</textarea>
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
            <button type="submit" class="btn btn-success">Save Equipment</button>
        </div>
    </form>
</div>
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('equipmentForm');

    const rules = {
        equipment_name: { required: true, pattern: /^[A-Za-z\s\.]+$/, maxLength: 100 },
        equipment_code: { required: true, pattern: /^[A-Za-z0-9]+$/, maxLength: 30 },
        manufacturer_name: { required: true, pattern: /^[A-Za-z\s]+$/, maxLength: 100 },
        model_name: { required: false, pattern: /^[A-Za-z0-9\-\/]+$/, maxLength: 50 },
        year_of_make: { required: true, min: 1950, max: new Date().getFullYear() },
        range_accuracy: { required: true, maxLength: 80 },
        working_range: { required: true, maxLength: 350 },
        last_calibration_date: { required: true, pastOrToday: true },
        calibration_due_date: { required: true, afterFieldId: 'last_calibration_date' },
        calibration_certificate_number: { required: true, maxLength: 50 },
        calibrated_by: { required: true, maxLength: 100 },
        calibration_agency_certification_file: { fileTypes: ['jpg', 'jpeg', 'png'], maxSizeMB: 2 },
        equipment_picture: { fileTypes: ['jpg', 'jpeg', 'png'], maxSizeMB: 2 },
        warranty_status: { required: true, maxLength: 50 },
        maintenance_type: { required: true },
        maintenance_frequency: { required: true, maxLength: 50 },
        last_maintenance_date: { required: true, pastOrToday: true },
        date_of_incident: { required: false, pastOrToday: true },
        type: { required: true, maxLength: 50 },
        description: { required: true, maxLength: 500 },
        status: { required: true }
    };

    function showError(input, msg) {
        input.classList.add('is-invalid');
        let container = input.closest('.col-md-6, .col-md-12');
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
        let container = input.closest('.col-md-6, .col-md-12');
        let errorEl = container.querySelector('.invalid-feedback');
        if (errorEl) errorEl.textContent = '';
    }

    function validateField(input) {
        const rule = rules[input.name];
        if (!rule) return true;

        clearError(input);
        const val = input.value.trim();

        if (rule.required && !val) {
            showError(input, 'This field is required.');
            return false;
        }

        if (rule.pattern && val && !rule.pattern.test(val)) {
            showError(input, 'Invalid characters.');
            return false;
        }

        if (rule.maxLength && val.length > rule.maxLength) {
            showError(input, `Maximum ${rule.maxLength} characters allowed.`);
            return false;
        }

        if (rule.min && Number(val) < rule.min) {
            showError(input, `Minimum value allowed is ${rule.min}.`);
            return false;
        }

        if (rule.max && Number(val) > rule.max) {
            showError(input, `Maximum value allowed is ${rule.max}.`);
            return false;
        }

        // Past or today date check
        if (rule.pastOrToday && val) {
            const date = new Date(val);
            const today = new Date();
            today.setHours(0,0,0,0);
            if (date > today) {
                showError(input, 'Date cannot be in the future.');
                return false;
            }
        }

        // After other field date check
        if (rule.afterFieldId && val) {
            const otherDateVal = document.getElementById(rule.afterFieldId).value;
            if (otherDateVal && new Date(val) <= new Date(otherDateVal)) {
                showError(input, `Date must be after ${rule.afterFieldId.replace(/_/g, ' ')}.`);
                return false;
            }
        }

        // File type and size check
        if (input.type === 'file' && input.files.length > 0) {
            const file = input.files[0];
            const allowedTypes = rule.fileTypes;
            const maxSizeMB = rule.maxSizeMB;
            const ext = file.name.split('.').pop().toLowerCase();

            if (allowedTypes && !allowedTypes.includes(ext)) {
                showError(input, `File must be one of: ${allowedTypes.join(', ')}.`);
                return false;
            }

            if (maxSizeMB && file.size > maxSizeMB * 1024 * 1024) {
                showError(input, `File size must be less than ${maxSizeMB} MB.`);
                return false;
            }
        }

        return true;
    }

    form.querySelectorAll('input, select, textarea').forEach(input => {
        input.addEventListener('blur', () => validateField(input));
    });

    form.addEventListener('submit', function (e) {
        let valid = true;
        Object.keys(rules).forEach(field => {
            const input = form.elements[field];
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
