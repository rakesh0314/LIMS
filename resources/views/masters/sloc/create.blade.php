@extends('dashboard')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between mb-3">
        <h2 class="fw-bold">Add SLOC</h2>
        <a href="{{ route('sloc-masters.index') }}" class="btn btn-secondary">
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

    <form method="POST" action="{{ route('sloc-masters.store') }}" id="slocForm" novalidate>
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label for="select_sample_type" class="form-label">Select Sample Type *</label>
                <input type="text" name="select_sample_type" id="select_sample_type" class="form-control" maxlength="50" required value="{{ old('select_sample_type') }}">
            </div>
            <div class="col-md-6">
                <label for="wh" class="form-label">WH *</label>
                <input type="text" name="wh" id="wh" class="form-control" maxlength="50" required value="{{ old('wh') }}">
            </div>
            <div class="col-md-6">
                <label for="bin" class="form-label">Bin *</label>
                <input type="text" name="bin" id="bin" class="form-control" maxlength="30" required value="{{ old('bin') }}">
            </div>
            <div class="col-md-6">
                <label for="sub_bin" class="form-label">Sub Bin *</label>
                <input type="text" name="sub_bin" id="sub_bin" class="form-control" maxlength="30" required value="{{ old('sub_bin') }}">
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
            <button type="submit" class="btn btn-success">Submit</button>
        </div>
    </form>
</div>
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('slocForm');
    const rules = {
        select_sample_type: { required:true, maxLength:50 },
        wh: { required:true, maxLength:50, pattern: /^[A-Za-z0-9\s\-]+$/ },
        bin: { required:true, maxLength:30, pattern:/^[A-Za-z0-9]+$/ },
        sub_bin: { required:true, maxLength:30, pattern:/^[A-Za-z0-9]+$/ },
        status: { required:true }
    };

    function showError(input, message) {
        input.classList.add('is-invalid');
        let container = input.closest('.col-md-6');
        let error = container.querySelector('.invalid-feedback');
        if (!error) {
            error = document.createElement('div');
            error.className = 'invalid-feedback';
            container.appendChild(error);
        }
        error.textContent = message;
    }

    function clearError(input) {
        input.classList.remove('is-invalid');
        let container = input.closest('.col-md-6');
        let error = container.querySelector('.invalid-feedback');
        if (error) error.textContent = '';
    }

    function validateInput(input) {
        const ruleset = rules[input.name];
        if (!ruleset) return true;

        clearError(input);
        let val = input.value.trim();

        if(ruleset.required && !val) {
            showError(input, 'This field is required.');
            return false;
        }

        if(ruleset.maxLength && val.length > ruleset.maxLength) {
            showError(input, `Maximum ${ruleset.maxLength} characters allowed.`);
            return false;
        }

        if(ruleset.pattern && val && !ruleset.pattern.test(val)) {
            showError(input, 'Invalid characters.');
            return false;
        }

        return true;
    }

    form.querySelectorAll('input, select').forEach(input => {
        input.addEventListener('blur', () => validateInput(input));
    });

    form.addEventListener('submit', e => {
        let valid = true;
        Object.keys(rules).forEach(fieldName => {
            let input = form.elements[fieldName];
            if (input && !validateInput(input)) valid = false;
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
