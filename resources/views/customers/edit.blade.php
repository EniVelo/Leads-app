@extends('layouts.app')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Edit Customer</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('customers.index') }}">Customers</a></li>
                    <li class="breadcrumb-item active">Edit Customer</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid" style="max-width: 900px;">
    <div class="card shadow-sm border-0">
        <!-- Header -->
        <div class="card-header bg-primary bg-opacity-10 border-bottom border-primary py-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-1 text-dark">
                        <i class="fas fa-user-edit me-2"></i>
                        Edit: {{ $customer->first_name }} {{ $customer->last_name }}
                    </h5>
                    <small class="text-muted">Update customer information</small>
                </div>
                @if($customer->organization_name)
                <span class="badge bg-secondary">
                    {{ $customer->organization_name }}
                </span>
                @endif
            </div>
        </div>

        <div class="card-body p-4">
            <!-- Display Validation Errors -->
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong><i class="fas fa-exclamation-triangle me-2"></i>Please fix the following errors:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Success Message -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form action="{{ route('customers.update', $customer->id) }}" method="POST" autocomplete="off">
                @csrf
                @method('PUT')

                <!-- Personal Information Section -->
                <div class="mb-4">
                    <h6 class="text-uppercase text-muted small fw-semibold mb-3 border-bottom pb-2">
                        <i class="fas fa-user me-1"></i> Personal Information
                    </h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="first_name" class="form-label">
                                First Name <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                name="first_name"
                                id="first_name"
                                value="{{ old('first_name', $customer->first_name) }}"
                                class="form-control @error('first_name') is-invalid @enderror"
                                required
                                placeholder="Enter first name"
                            >
                            @error('first_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="last_name" class="form-label">
                                Last Name <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                name="last_name"
                                id="last_name"
                                value="{{ old('last_name', $customer->last_name) }}"
                                class="form-control @error('last_name') is-invalid @enderror"
                                required
                                placeholder="Enter last name"
                            >
                            @error('last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Contact Information Section -->
                <div class="mb-4">
                    <h6 class="text-uppercase text-muted small fw-semibold mb-3 border-bottom pb-2">
                        <i class="fas fa-address-book me-1"></i> Contact Information
                    </h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="email" class="form-label">
                                <i class="fas fa-envelope me-1"></i> Email Address
                            </label>
                            <input
                                type="email"
                                name="email"
                                id="email"
                                value="{{ old('email', $customer->email) }}"
                                class="form-control @error('email') is-invalid @enderror"
                                placeholder="email@example.com"
                            >
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="form-label">
                                <i class="fas fa-phone me-1"></i> Phone Number
                            </label>
                            <input
                                type="text"
                                name="phone"
                                id="phone"
                                value="{{ old('phone', $customer->phone) }}"
                                class="form-control @error('phone') is-invalid @enderror"
                                placeholder="+1 (555) 123-4567"
                            >
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Location Information Section -->
                <div class="mb-4">
                    <h6 class="text-uppercase text-muted small fw-semibold mb-3 border-bottom pb-2">
                        <i class="fas fa-map-marker-alt me-1"></i> Location Information
                    </h6>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="city" class="form-label">
                                <i class="fas fa-city me-1"></i> City
                            </label>
                            <input
                                type="text"
                                name="city"
                                id="city"
                                value="{{ old('city', $customer->city) }}"
                                class="form-control @error('city') is-invalid @enderror"
                                placeholder="Enter city"
                            >
                            @error('city')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="state" class="form-label">
                                <i class="fas fa-map me-1"></i> State
                            </label>
                            <input
                                type="text"
                                name="state"
                                id="state"
                                value="{{ old('state', $customer->state) }}"
                                class="form-control @error('state') is-invalid @enderror"
                                placeholder="Enter state"
                            >
                            @error('state')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="country" class="form-label">
                                <i class="fas fa-globe me-1"></i> Country
                            </label>
                            <input
                                type="text"
                                name="country"
                                id="country"
                                value="{{ old('country', $customer->country) }}"
                                class="form-control @error('country') is-invalid @enderror"
                                placeholder="Enter country"
                            >
                            @error('country')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Organization Information Section -->
                <div class="mb-4">
                    <h6 class="text-uppercase text-muted small fw-semibold mb-3 border-bottom pb-2">
                        <i class="fas fa-building me-1"></i> Organization Information
                    </h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="organization_name" class="form-label">
                                <i class="fas fa-briefcase me-1"></i> Organization Name
                            </label>
                            <input
                                type="text"
                                name="organization_name"
                                id="organization_name"
                                value="{{ old('organization_name', $customer->organization_name) }}"
                                class="form-control @error('organization_name') is-invalid @enderror"
                                placeholder="Enter organization name"
                            >
                            @error('organization_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="industry" class="form-label">
                                <i class="fas fa-industry me-1"></i> Industry
                            </label>
                            <input
                                type="text"
                                name="industry"
                                id="industry"
                                value="{{ old('industry', $customer->industry) }}"
                                class="form-control @error('industry') is-invalid @enderror"
                                placeholder="Enter industry"
                            >
                            @error('industry')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Assignment Section -->
                <div class="mb-4">
                    <h6 class="text-uppercase text-muted small fw-semibold mb-3 border-bottom pb-2">
                        <i class="fas fa-user-tag me-1"></i> Assignment
                    </h6>
                    <div class="row">
                        <div class="col-md-12">
                            <label for="owner_id" class="form-label">
                                <i class="fas fa-user-circle me-1"></i> Assign to User
                            </label>
                            <select
                                name="owner_id"
                                id="owner_id"
                                class="form-select @error('owner_id') is-invalid @enderror"
                            >
                                <option value="">-- Not Assigned --</option>
                                @foreach($salesUsers as $user)
                                    <option value="{{ $user->id }}" {{ old('owner_id', $customer->owner_id) == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('owner_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">
                                Select a sales representative to assign this customer
                            </small>
                        </div>
                    </div>
                </div>

                <!-- Notes Section -->
                <div class="mb-4">
                    <h6 class="text-uppercase text-muted small fw-semibold mb-3 border-bottom pb-2">
                        <i class="fas fa-sticky-note me-1"></i> Additional Notes
                    </h6>
                    <div class="row">
                        <div class="col-12">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea
                                name="notes"
                                id="notes"
                                class="form-control @error('notes') is-invalid @enderror"
                                rows="5"
                                placeholder="Add any additional notes or comments about this customer..."
                            >{{ old('notes', $customer->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <hr class="my-4">
                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ route('customers.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times me-1"></i> Cancel
                    </a>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Update Customer
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Info Card -->
    <div class="card shadow-sm border-0 mt-3 bg-light">
        <div class="card-body p-3">
            <small class="text-muted">
                <i class="fas fa-info-circle me-1"></i>
                <strong>Tip:</strong> Fields marked with <span class="text-danger">*</span> are required.
                Make sure to save your changes before leaving this page.
            </small>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.querySelector('form');

        // Warn user about unsaved changes
        let formChanged = false;
        form.addEventListener('change', function() {
            formChanged = true;
        });

        window.addEventListener('beforeunload', function(e) {
            if (formChanged) {
                e.preventDefault();
                e.returnValue = '';
            }
        });

        form.addEventListener('submit', function() {
            formChanged = false;
        });
    });
</script>
@endpush
@endsection
