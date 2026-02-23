@extends('layouts.app')

@section('content')

<div class="row">
  <div class="col-12">
      <div class="page-title-box d-sm-flex align-items-center justify-content-between">
          <h4 class="mb-sm-0 fw-bold text-dark">Add Customer</h4>
          <div class="page-title-right">
              <ol class="breadcrumb m-0">
                  <li class="breadcrumb-item"><a href="{{ route('customers.index') }}" class="text-decoration-none">Customers</a></li>
                  <li class="breadcrumb-item active">Add Customer</li>
              </ol>
          </div>
      </div>
  </div>
</div>

<div class="container" style="max-width: 900px;">
    <div class="card shadow-lg border-0" style="border-radius: 12px; overflow: hidden;">

        <!-- Header -->
        <div class="card-header border-bottom py-4" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%);">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0 text-white fw-bold">
                    <i class="ri-user-add-line me-2"></i>
                    Create New Customer
                </h5>
                <div class="bg-white bg-opacity-25 rounded px-3 py-2">
                    <span class="text-white small fw-semibold"><i class="ri-file-list-3-line me-1"></i> Customer Form</span>
                </div>
            </div>
        </div>

        <div style="padding: 40px; background: #fafbfc;">

            {{-- Success message --}}
            @if(session('success'))
                <div class="alert border-0 shadow-sm mb-4" style="background: #ecfdf5; border-left: 4px solid #10b981 !important; color: #047857;">
                    <i class="ri-checkbox-circle-line me-2 fs-5"></i>{{ session('success') }}
                </div>
            @endif

            {{-- Error messages --}}
            @if($errors->any())
            <div class="alert border-0 shadow-sm mb-4" style="background: #fef2f2; border-left: 4px solid #ef4444 !important; color: #dc2626;">
                <ul class="mb-0">
                  @foreach($errors->all() as $error)
                    <li><i class="ri-error-warning-line me-2"></i>{{ $error }}</li>
                  @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('customers.store') }}" method="POST" autocomplete="off">
                @csrf

                {{-- Personal Information --}}
                <div class="row mb-4">
                    <h6 class="text-uppercase small fw-bold mb-3 pb-3" style="color: #065f46; letter-spacing: 1px; border-bottom: 2px solid #e5e7eb;">
                        <i class="ri-user-line me-2 fs-5" style="color: #10b981;"></i> Personal Information
                    </h6>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small" style="color: #374151;">First Name <span style="color: #ef4444;">*</span></label>
                        <input type="text" name="first_name" class="form-control shadow-sm" style="border: 1px solid #d1d5db; background-color: #ffffff; transition: all 0.2s;" value="{{ old('first_name') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small" style="color: #374151;">Last Name <span style="color: #ef4444;">*</span></label>
                        <input type="text" name="last_name" class="form-control shadow-sm" style="border: 1px solid #d1d5db; background-color: #ffffff; transition: all 0.2s;" value="{{ old('last_name') }}" required>
                    </div>
                </div>

                {{-- Contact Information --}}
                <div class="row mb-4">
                    <h6 class="text-uppercase small fw-bold mb-3 pb-3" style="color: #065f46; letter-spacing: 1px; border-bottom: 2px solid #e5e7eb;">
                        <i class="ri-contacts-line me-2 fs-5" style="color: #10b981;"></i> Contact Details
                    </h6>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small" style="color: #374151;">Email</label>
                        <div class="input-group shadow-sm">
                            <span class="input-group-text" style="background-color: #f3f4f6; border: 1px solid #d1d5db; border-right: none;"><i class="ri-mail-line" style="color: #6b7280;"></i></span>
                            <input type="email" name="email" class="form-control" style="border: 1px solid #d1d5db; border-left: none; background-color: #ffffff; transition: all 0.2s;" value="{{ old('email') }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small" style="color: #374151;">Phone</label>
                        <div class="input-group shadow-sm">
                            <span class="input-group-text" style="background-color: #f3f4f6; border: 1px solid #d1d5db; border-right: none;"><i class="ri-phone-line" style="color: #6b7280;"></i></span>
                            <input type="text" name="phone" class="form-control" style="border: 1px solid #d1d5db; border-left: none; background-color: #ffffff; transition: all 0.2s;" value="{{ old('phone') }}">
                        </div>
                    </div>
                </div>

                {{-- Location Information --}}
                <div class="row mb-4">
                    <h6 class="text-uppercase small fw-bold mb-3 pb-3" style="color: #065f46; letter-spacing: 1px; border-bottom: 2px solid #e5e7eb;">
                        <i class="ri-map-pin-line me-2 fs-5" style="color: #10b981;"></i> Location Information
                    </h6>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small" style="color: #374151;">City</label>
                        <input type="text" name="city" class="form-control shadow-sm" style="border: 1px solid #d1d5db; background-color: #ffffff; transition: all 0.2s;" value="{{ old('city') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small" style="color: #374151;">State/Province</label>
                        <input type="text" name="state" class="form-control shadow-sm" style="border: 1px solid #d1d5db; background-color: #ffffff; transition: all 0.2s;" value="{{ old('state') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small" style="color: #374151;">Country</label>
                        <input type="text" name="country" class="form-control shadow-sm" style="border: 1px solid #d1d5db; background-color: #ffffff; transition: all 0.2s;" value="{{ old('country') }}">
                    </div>
                </div>

                {{-- Organization Information --}}
                <div class="row mb-4">
                    <h6 class="text-uppercase small fw-bold mb-3 pb-3" style="color: #065f46; letter-spacing: 1px; border-bottom: 2px solid #e5e7eb;">
                        <i class="ri-building-line me-2 fs-5" style="color: #10b981;"></i> Organization Information
                    </h6>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small" style="color: #374151;">Organization Name</label>
                        <input type="text" name="organization_name" class="form-control shadow-sm" style="border: 1px solid #d1d5db; background-color: #ffffff; transition: all 0.2s;" value="{{ old('organization_name') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small" style="color: #374151;">Industry</label>
                        <input type="text" name="industry" class="form-control shadow-sm" style="border: 1px solid #d1d5db; background-color: #ffffff; transition: all 0.2s;" value="{{ old('industry') }}">
                    </div>
                </div>

                {{-- Assignment --}}
                <div class="mb-4">
                    <h6 class="text-uppercase small fw-bold mb-3 pb-3" style="color: #065f46; letter-spacing: 1px; border-bottom: 2px solid #e5e7eb;">
                        <i class="ri-user-settings-line me-2 fs-5" style="color: #10b981;"></i> Assignment
                    </h6>
                    <label class="form-label fw-semibold small" style="color: #374151;">Assigned To (Sales User)</label>
                    <div class="input-group shadow-sm">
                        <span class="input-group-text" style="background-color: #f3f4f6; border: 1px solid #d1d5db; border-right: none;"><i class="ri-user-3-line" style="color: #6b7280;"></i></span>
                        <select name="owner_id" class="form-select" style="border: 1px solid #d1d5db; border-left: none; background-color: #ffffff; transition: all 0.2s;">
                            <option value="">-- Choose Sales User --</option>
                            @foreach($salesUsers as $user)
                                <option value="{{ $user->id }}" {{ old('owner_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Notes --}}
                <div class="mb-4">
                    <h6 class="text-uppercase small fw-bold mb-3 pb-3" style="color: #065f46; letter-spacing: 1px; border-bottom: 2px solid #e5e7eb;">
                        <i class="ri-sticky-note-line me-2 fs-5" style="color: #10b981;"></i> Additional Notes
                    </h6>
                    <label class="form-label fw-semibold small" style="color: #374151;">Notes</label>
                    <textarea name="notes" class="form-control shadow-sm" style="border: 1px solid #d1d5db; background-color: #ffffff; transition: all 0.2s; resize: vertical;" rows="4">{{ old('notes') }}</textarea>
                </div>

                {{-- Submit Button --}}
                <div class="d-flex justify-content-center mt-5 mb-3">
                    <button
                        type="submit"
                        class="btn px-3 py-2 shadow border-0 fw-semibold"
                        style="
                            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
                            color: white;
                            border-radius: 6px;
                            transition: all 0.3s;
                            letter-spacing: 0.3px;
                            font-size: 1rem;
                        "
                    >
                        <i class="ri-save-line me-2"></i> Save Customer
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<style>
    .form-control:focus, .form-select:focus {
        background-color: #fff !important;
        border-color: #10b981 !important;
        box-shadow: 0 0 0 0.2rem rgba(16, 185, 129, 0.15) !important;
        transform: translateY(-1px);
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(5, 150, 105, 0.3) !important;
    }

    .input-group:focus-within {
        box-shadow: 0 0 0 0.2rem rgba(16, 185, 129, 0.15);
        border-radius: 0.25rem;
    }

    .input-group:focus-within .input-group-text {
        border-color: #10b981;
        background-color: #d1fae5;
    }

    .input-group:focus-within .form-control,
    .input-group:focus-within .form-select {
        border-color: #10b981;
    }

    .alert {
        border-radius: 8px;
        animation: slideIn 0.3s ease-out;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    label {
        margin-bottom: 0.5rem;
    }

    .card {
        border: 1px solid #e5e7eb;
    }

    .form-control:hover, .form-select:hover {
        border-color: #9ca3af;
    }
</style>

@endsection
