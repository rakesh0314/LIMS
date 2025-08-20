@extends('dashboard')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between mb-3">
        <h2 class="fw-bold">Add Box</h2>
        <a href="{{ route('box-masters.index') }}" class="btn btn-secondary">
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

    <form action="{{ route('box-masters.store') }}" method="POST" id="boxForm" novalidate>
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label for="box_number" class="form-label">Box Number *</label>
                <input type="text" name="box_number" id="box_number" class="form-control" maxlength="30" required value="{{ old('box_number') }}">
            </div>
            <div class="col-md-6">
                <label for="status" class="form-label">Status *</label>
                <select name="status" id="status" class="form-select" required>
                    <option value="">-- Select Status --</option>
                    <option value="Active" {{ old('status')=='Active' ? 'selected' : '' }}>Active</option>
                    <option value="Inactive" {{ old('status')=='Inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
        </div>
        <div class="mt-4 d-flex justify-content-end">
            <button type="reset" class="btn btn-outline-secondary me-2">Reset</button>
            <button type="submit" class="btn btn-success">Save Box</button>
        </div>
    </form>
</div>
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('boxForm');
    const rules = {
        box_number: { required: true, pattern: /^[A-Za-z0-9]+$/, maxLength: 30 },
        status: { required: true }
    };

    function showError(input, message) {
        input.classList.add('is-invalid');
        const container = input.closest('.col-md-6');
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
        const container = input.closest('.col-md-6');
        let error = container.querySelector('.invalid-feedback');
        if (error) error.textContent = '';
    }

    function validateInput(input) {
        const r = rules[input.name];
        if (!r) return true;

        clearError(input);
        let val = input.value.trim();

        if (r.required && !val) {
            showError(input, 'This field is required.');
            return false;
        }

        if (r.pattern && !r.pattern.test(val)) {
            showError(input, 'Only alphanumeric characters allowed.');
            return false;
        }

        if (r.maxLength && val.length > r.maxLength) {
            showError(input, `Maximum length is ${r.maxLength} characters.`);
            return false;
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
            alert('Fix errors before submitting.');
        }
    });

    form.querySelector('button[type=reset]').addEventListener('click', () => {
        form.querySelectorAll('.is-invalid').forEach(el => clearError(el));
    });
});
</script>
@endpush
