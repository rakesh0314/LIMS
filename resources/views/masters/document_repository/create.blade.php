@extends('dashboard')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between mb-3">
        <h2 class="fw-bold">Upload Document</h2>
        <a href="{{ route('document-repository.index') }}" class="btn btn-secondary">
            <i class="fa fa-arrow-left me-2"></i> Back
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger"><ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul></div>
    @endif

    <form action="{{ route('document-repository.store') }}" method="POST" enctype="multipart/form-data" id="documentForm" novalidate>
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label for="doc_type" class="form-label">Document Type *</label>
                <input type="text" name="doc_type" id="doc_type" class="form-control" maxlength="50" required value="{{ old('doc_type') }}">
            </div>
            <div class="col-md-6">
                <label for="doc_title" class="form-label">Document Title *</label>
                <input type="text" name="doc_title" id="doc_title" class="form-control" maxlength="100" required value="{{ old('doc_title') }}">
            </div>
            <div class="col-md-6">
                <label for="doc_file" class="form-label">Document File (PDF, DOC, JPG, PNG up to 5MB) *</label>
                <input type="file" name="doc_file" id="doc_file" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" required>
            </div>
            <div class="col-md-6">
                <label for="doc_format" class="form-label">Document Format *</label>
                <input type="text" name="doc_format" id="doc_format" class="form-control" maxlength="50" required value="{{ old('doc_format') }}">
            </div>
            <div class="col-md-6">
                <label for="uploaded_by" class="form-label">Uploaded By *</label>
                <input type="text" name="uploaded_by" id="uploaded_by" class="form-control" maxlength="100" required value="{{ old('uploaded_by') }}">
            </div>
            <div class="col-md-6">
                <label for="upload_date" class="form-label">Upload Date *</label>
                <input type="date" name="upload_date" id="upload_date" class="form-control" max="{{ date('Y-m-d') }}" required value="{{ old('upload_date') }}">
            </div>
            <div class="col-md-6">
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
            <button type="submit" class="btn btn-success">Upload</button>
        </div>
    </form>
</div>
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('documentForm');
    const rules = {
        doc_type: { required: true, maxLength: 50 },
        doc_title: { required: true, maxLength: 100 },
        doc_file: { required: true, fileTypes: ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'], maxSizeMB: 5 },
        doc_format: { required: true, maxLength: 50 },
        uploaded_by: { required: true, maxLength: 100 },
        upload_date: { required: true, maxDate: new Date() },
        status: { required: true }
    };

    function showError(input, msg) {
        input.classList.add('is-invalid');
        const container = input.closest('.col-md-6');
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
        const container = input.closest('.col-md-6');
        const errorEl = container.querySelector('.invalid-feedback');
        if (errorEl) errorEl.textContent = '';
    }

    function validateField(input) {
        const rule = rules[input.name];
        if (!rule) return true;
        clearError(input);
        const val = input.value.trim();
        
        if (rule.required && (!val || (input.type === 'file' && input.files.length === 0))) {
            showError(input, 'This field is required.');
            return false;
        }

        if (rule.maxLength && val.length > rule.maxLength) {
            showError(input, `Maximum ${rule.maxLength} characters allowed.`);
            return false;
        }

        if (rule.fileTypes && input.type === 'file' && input.files.length > 0) {
            const file = input.files[0];
            const ext = file.name.split('.').pop().toLowerCase();
            if (!rule.fileTypes.includes(ext)) {
                showError(input, `Invalid file type. Allowed: ${rule.fileTypes.join(', ')}.`);
                return false;
            }
            if (rule.maxSizeMB && file.size > rule.maxSizeMB * 1024 * 1024) {
                showError(input, `File size must be less than ${rule.maxSizeMB} MB.`);
                return false;
            }
        }

        if (rule.maxDate && val) {
            const today = new Date();
            const inputDate = new Date(val);
            if (inputDate > today) {
                showError(input, 'Date cannot be in the future.');
                return false;
            }
        }

        return true;
    }

    form.querySelectorAll('input, select').forEach(input => {
        input.addEventListener('blur', () => validateField(input));
    });

    form.addEventListener('submit', e => {
        let valid = true;
        Object.keys(rules).forEach(name => {
            const input = form.elements[name];
            if (input && !validateField(input)) valid = false;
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
