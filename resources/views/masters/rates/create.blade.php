@extends('dashboard')

@section('content')
<div class="container-fluid">
    <div class="mb-3 d-flex justify-content-between">
        <h2 class="fw-bold">Add Rate</h2>
        <a href="{{ route('rate-masters.index') }}" class="btn btn-secondary">
            <i class="fa fa-arrow-left me-2"></i>Back
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger"><ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul></div>
    @endif

    <form action="{{ route('rate-masters.store') }}" method="POST" id="rateForm" novalidate>
        @csrf
        <div class="row g-3">
            <div class="col-md-4">
                <label for="rate_type" class="form-label">Rate Type *</label>
                <input type="text" name="rate_type" id="rate_type" class="form-control" maxlength="50" required value="{{ old('rate_type') }}">
            </div>
            <div class="col-md-4">
                <label for="rate_group" class="form-label">Rate Group *</label>
                <input type="text" name="rate_group" id="rate_group" class="form-control" maxlength="50" required value="{{ old('rate_group') }}">
            </div>
            <div class="col-md-4">
                <label for="rate_type_date" class="form-label">Rate Date *</label>
                <input type="date" name="rate_type_date" id="rate_type_date" class="form-control" max="{{ date('Y-m-d') }}" required value="{{ old('rate_type_date') }}">
            </div>
            <div class="col-md-4">
                <label for="rate" class="form-label">Rate *</label>
                <input type="number" name="rate" id="rate" class="form-control" min="0" step="0.01" required value="{{ old('rate') }}">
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
            <button type="submit" class="btn btn-success">Save Rate</button>
        </div>
    </form>
</div>
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('rateForm');

    const rules = {
        rate_type: { required: true, maxLength: 50 },
        rate_group: { required: true, maxLength: 50 },
        rate_type_date: { required: true, maxDate: new Date() },
        rate: { required: true, min: 0 },
        status: { required: true }
    };

    function showError(input, msg) {
        input.classList.add('is-invalid');
        let container = input.closest('.col-md-4');
        let error = container.querySelector('.invalid-feedback');
        if (!error) {
            error = document.createElement('div');
            error.className = 'invalid-feedback';
            container.appendChild(error);
        }
        error.textContent = msg;
    }

    function clearError(input) {
        input.classList.remove('is-invalid');
        let container = input.closest('.col-md-4');
        let error = container.querySelector('.invalid-feedback');
        if (error) error.textContent = '';
    }

    function validateInput(input) {
        const rule = rules[input.name];
        if (!rule) return true;

        clearError(input);
        let val = input.value.trim();

        if (rule.required && !val) {
            showError(input, 'This field is required.');
            return false;
        }

        if (rule.maxLength && val.length > rule.maxLength) {
            showError(input, `Cannot exceed ${rule.maxLength} characters.`);
            return false;
        }

        if (rule.min !== undefined && val !== '' && Number(val) < rule.min) {
            showError(input, `Minimum value is ${rule.min}.`);
            return false;
        }

        if (rule.maxDate !== undefined && val !== '') {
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
        input.addEventListener('blur', () => validateInput(input));
    });

    form.addEventListener('submit', e => {
        let valid = true;
        Object.keys(rules).forEach(name => {
            const input = form.elements[name];
            if (input && !validateInput(input)) valid = false;
        });

        if (!valid) {
            e.preventDefault();
            alert('Please fix errors before submitting.');
        }
    });

    form.querySelector('button[type="reset"]').addEventListener('click', () => {
        form.querySelectorAll('.is-invalid').forEach(el => clearError(el));
    });
});
</script>
@endpush
