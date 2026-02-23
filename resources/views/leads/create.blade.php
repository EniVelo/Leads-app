@extends('layouts.app')

@section('content')

<div class="row">
  <div class="col-12">
      <div class="page-title-box d-sm-flex align-items-center justify-content-between">
          <h4 class="mb-sm-0 fw-bold text-dark">Add Lead</h4>
          <div class="page-title-right">
              <ol class="breadcrumb m-0">
                  <li class="breadcrumb-item"><a href="javascript: void(0);" class="text-decoration-none">Leads</a></li>
                  <li class="breadcrumb-item active">Add Lead</li>
              </ol>
          </div>
      </div>
  </div>
</div>


<div class="container" style="max-width: 900px;">
    <div class="card shadow-lg border-0" style="border-radius: 12px; overflow: hidden;">

        <!-- Header -->
        <div class="card-header border-bottom py-4" style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0 text-white fw-bold">
                    <i class="ri-user-add-line me-2"></i>
                    Create New Lead
                </h5>
                <div class="bg-white bg-opacity-25 rounded px-3 py-2">
                    <span class="text-white small fw-semibold"><i class="ri-file-list-3-line me-1"></i> Lead Form</span>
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

    <form action="{{ route('leads.store') }}" method="POST" autocomplete="off">
        @csrf

        {{-- Rreshti 1: Salutation, First Name, Last Name --}}
        <div class="row mb-4">
            <h6 class="text-uppercase small fw-bold mb-3 pb-3" style="color: #1e3a8a; letter-spacing: 1px; border-bottom: 2px solid #e5e7eb;">
                <i class="ri-user-line me-2 fs-5" style="color: #3b82f6;"></i> Personal Information
            </h6>
            <div class="col-md-2">
                <label class="form-label fw-semibold small" style="color: #374151;">Salutation</label>
                <select name="salutation" class="form-select shadow-sm" style="border: 1px solid #d1d5db; background-color: #ffffff; transition: all 0.2s;">
                    <option value="">-- Choose --</option>
                    <option value="Mr." {{ old('salutation') == 'Mr.' ? 'selected' : '' }}>Mr.</option>
                    <option value="Mrs." {{ old('salutation') == 'Mrs.' ? 'selected' : '' }}>Mrs.</option>
                    <option value="Ms." {{ old('salutation') == 'Ms.' ? 'selected' : '' }}>Ms.</option>
                    <option value="Dr." {{ old('salutation') == 'Dr.' ? 'selected' : '' }}>Dr.</option>
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label fw-semibold small" style="color: #374151;">First Name <span style="color: #ef4444;">*</span></label>
                <input type="text" name="first_name" class="form-control shadow-sm" style="border: 1px solid #d1d5db; background-color: #ffffff; transition: all 0.2s;" value="{{ old('first_name') }}" required>
            </div>
            <div class="col-md-5">
                <label class="form-label fw-semibold small" style="color: #374151;">Last Name <span style="color: #ef4444;">*</span></label>
                <input type="text" name="last_name" class="form-control shadow-sm" style="border: 1px solid #d1d5db; background-color: #ffffff; transition: all 0.2s;" value="{{ old('last_name') }}" required>
            </div>
        </div>

        {{-- Rreshti 2: Gender, Job Title --}}
        <div class="row mb-4">
            <div class="col-md-3">
                <label class="form-label fw-semibold small" style="color: #374151;">Gender</label>
                <select name="gender" class="form-select shadow-sm" style="border: 1px solid #d1d5db; background-color: #ffffff; transition: all 0.2s;">
                    <option value="">-- Choose--</option>
                    <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                    <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                    <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                    <option value="prefer_not_to_say" {{ old('gender') == 'prefer_not_to_say' ? 'selected' : '' }}>Prefer not to say</option>
                </select>
            </div>
            <div class="col-md-9">
                <label class="form-label fw-semibold small" style="color: #374151;">Job Title</label>
                <input type="text" name="job_title" class="form-control shadow-sm" style="border: 1px solid #d1d5db; background-color: #ffffff; transition: all 0.2s;" value="{{ old('job_title') }}">
            </div>
        </div>

        {{-- Rreshti 3: Email, Phone --}}
        <div class="row mb-4">
             <h6 class="text-uppercase small fw-bold mb-3 pb-3" style="color: #1e3a8a; letter-spacing: 1px; border-bottom: 2px solid #e5e7eb;">
                <i class="ri-contacts-line me-2 fs-5" style="color: #3b82f6;"></i> Contact Details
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

        {{-- Rreshti 4: Adresa: City, State, Postal Code, Country --}}
        <div class="row mb-4">
            <div class="col-md-3">
                <label class="form-label fw-semibold small" style="color: #374151;">City</label>
                <input type="text" name="city" class="form-control shadow-sm" style="border: 1px solid #d1d5db; background-color: #ffffff; transition: all 0.2s;" value="{{ old('city') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold small" style="color: #374151;">State/Province</label>
                <input type="text" name="state" class="form-control shadow-sm" style="border: 1px solid #d1d5db; background-color: #ffffff; transition: all 0.2s;" value="{{ old('state') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold small" style="color: #374151;">Postal Code</label>
                <input type="text" name="postal_code" class="form-control shadow-sm" style="border: 1px solid #d1d5db; background-color: #ffffff; transition: all 0.2s;" value="{{ old('postal_code') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold small" style="color: #374151;">Country</label>
                <input type="text" name="country" class="form-control shadow-sm" style="border: 1px solid #d1d5db; background-color: #ffffff; transition: all 0.2s;" value="{{ old('country') }}">
            </div>
        </div>

        {{-- Rreshti 8: Lead Type, Request Type --}}
        <div class="row mb-4">
            <div class="col-md-6">
                <label class="form-label fw-semibold small" style="color: #374151;">Lead Type</label>
                <select name="lead_type" id="leadTypeSelect" class="form-select shadow-sm" style="border: 1px solid #d1d5db; background-color: #ffffff; transition: all 0.2s;">
                    <option value="">-- Choose --</option>
                    @foreach($leadTypeOptions as $option)
                        <option value="{{ $option }}" {{ old('lead_type') == $option ? 'selected' : '' }}>{{ $option }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small" style="color: #374151;">Request Type</label>
                <select name="request_type" class="form-select shadow-sm" style="border: 1px solid #d1d5db; background-color: #ffffff; transition: all 0.2s;">
                    <option value="">-- Choose --</option>
                    @foreach($requestTypeOptions as $option)
                        <option value="{{ $option }}" {{ old('request_type') == $option ? 'selected' : '' }}>{{ $option }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Fushat e organizates, vtm kur Lead Type eshte "Company" --}}
        <div id="organizationFields" style="display: none;">
            <div class="p-4 mb-4 rounded-3 shadow-sm" style="background: linear-gradient(to right, #eff6ff, #dbeafe); border-left: 4px solid #3b82f6;">
                <h6 class="text-uppercase small fw-bold mb-3" style="color: #1e3a8a; letter-spacing: 1px;">
                    <i class="ri-building-line me-2 fs-5" style="color: #3b82f6;"></i> Organization Details
                </h6>

            {{-- Rreshti 5: Organization Name --}}
            <div class="mb-3">
                <label class="form-label fw-semibold small" style="color: #374151;">Organization Name</label>
                <input type="text" name="organization_name" class="form-control shadow-sm" style="border: 1px solid #d1d5db; background-color: #ffffff; transition: all 0.2s;" value="{{ old('organization_name') }}">
            </div>

            {{-- Rreshti 6: Number of Employees, Market Segment --}}
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold small" style="color: #374151;">Number of Employees</label>
                    <select name="no_of_employees" class="form-select shadow-sm" style="border: 1px solid #d1d5db; background-color: #ffffff; transition: all 0.2s;">
                        <option value="">-- Choose --</option>
                        @foreach($numberOfEmployeesOptions as $option)
                            <option value="{{ $option }}" {{ old('no_of_employees') == $option ? 'selected' : '' }}>{{ $option }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small" style="color: #374151;">Market Segment</label>
                    <select name="market_segment" class="form-select shadow-sm" style="border: 1px solid #d1d5db; background-color: #ffffff; transition: all 0.2s;">
                        <option value="">-- Choose --</option>
                        @foreach($marketSegmentOptions as $option)
                            <option value="{{ $option }}" {{ old('market_segment') == $option ? 'selected' : '' }}>{{ $option }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Rreshti 7: Industry, Territory --}}
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold small" style="color: #374151;">Industry</label>
                    <select name="industry" class="form-select shadow-sm" style="border: 1px solid #d1d5db; background-color: #ffffff; transition: all 0.2s;">
                        <option value="">-- Choose --</option>
                        @foreach($industryOptions as $option)
                            <option value="{{ $option }}" {{ old('industry') == $option ? 'selected' : '' }}>{{ $option }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small" style="color: #374151;">Territory</label>
                    <input type="text" name="territory" class="form-control shadow-sm" style="border: 1px solid #d1d5db; background-color: #ffffff; transition: all 0.2s;" value="{{ old('territory') }}">
                </div>
            </div>
            </div>
        </div>

        {{-- Rreshti 9: Source, Status, Priority --}}
        <div class="row mb-4">
            <h6 class="text-uppercase small fw-bold mb-3 pb-3" style="color: #1e3a8a; letter-spacing: 1px; border-bottom: 2px solid #e5e7eb;">
                <i class="ri-briefcase-line me-2 fs-5" style="color: #3b82f6;"></i> Lead Information
            </h6>
            <div class="col-md-4">
                <label class="form-label fw-semibold small" style="color: #374151;">Source</label>
                <select name="source" class="form-select shadow-sm" style="border: 1px solid #d1d5db; background-color: #ffffff; transition: all 0.2s;">
                    <option value="">-- Choose --</option>
                    <option value="Referral" {{ old('source') == 'Referral' ? 'selected' : '' }}>Referral</option>
                    <option value="Website" {{ old('source') == 'Website' ? 'selected' : '' }}>Website</option>
                    <option value="Cold Call" {{ old('source') == 'Cold Call' ? 'selected' : '' }}>Cold Call</option>
                    <option value="Social Media" {{ old('source') == 'Social Media' ? 'selected' : '' }}>Social Media</option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold small" style="color: #374151;">Status <span style="color: #ef4444;">*</span></label>
                <select name="status" class="form-select shadow-sm" style="border: 1px solid #d1d5db; background-color: #ffffff; transition: all 0.2s;" required>
                    <option value="new" {{ old('status') == 'new' ? 'selected' : '' }}>New</option>
                    <option value="contacted" {{ old('status') == 'contacted' ? 'selected' : '' }}>Contacted</option>
                    <option value="qualified" {{ old('status') == 'qualified' ? 'selected' : '' }}>Qualified</option>
                    <option value="lost" {{ old('status') == 'lost' ? 'selected' : '' }}>Lost</option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold small" style="color: #374151;">Priority <span style="color: #ef4444;">*</span></label>
                <select name="priority" class="form-select shadow-sm" style="border: 1px solid #d1d5db; background-color: #ffffff; transition: all 0.2s;" required>
                    <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low</option>
                    <option value="medium" {{ old('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
                </select>
            </div>
        </div>

        {{-- Rreshti 10: Assigned To --}}
        <div class="mb-4">
            <h6 class="text-uppercase small fw-bold mb-3 pb-3" style="color: #1e3a8a; letter-spacing: 1px; border-bottom: 2px solid #e5e7eb;">
                <i class="ri-user-settings-line me-2 fs-5" style="color: #3b82f6;"></i> Assignment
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

        {{-- Rreshti 11: Notes --}}
        <div class="mb-4">
             <h6 class="text-uppercase small fw-bold mb-3 pb-3" style="color: #1e3a8a; letter-spacing: 1px; border-bottom: 2px solid #e5e7eb;">
                <i class="ri-sticky-note-line me-2 fs-5" style="color: #3b82f6;"></i> Notes
            </h6>
            <label class="form-label fw-semibold small" style="color: #374151;">Notes</label>
            <textarea name="notes" class="form-control shadow-sm" style="border: 1px solid #d1d5db; background-color: #ffffff; transition: all 0.2s; resize: vertical;" rows="4">{{ old('notes') }}</textarea>
        </div>

        {{-- Rreshti 12: Lead Score, Follow Up Date --}}
        <div class="row mb-4">
            <div class="col-md-6">
                <label class="form-label fw-semibold small" style="color: #374151;">Lead Score</label>
                <div class="input-group shadow-sm">
                    <span class="input-group-text" style="background-color: #f3f4f6; border: 1px solid #d1d5db; border-right: none;"><i class="ri-star-line" style="color: #6b7280;"></i></span>
                    <input type="number" name="lead_score" class="form-control" style="border: 1px solid #d1d5db; border-left: none; background-color: #ffffff; transition: all 0.2s;" value="{{ old('lead_score') }}">
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold small" style="color: #374151;">Follow Up Date</label>
                <div class="input-group shadow-sm">
                    <span class="input-group-text" style="background-color: #f3f4f6; border: 1px solid #d1d5db; border-right: none;"><i class="ri-calendar-line" style="color: #6b7280;"></i></span>
                    <input type="datetime-local" name="follow_up_date" class="form-control" style="border: 1px solid #d1d5db; border-left: none; background-color: #ffffff; transition: all 0.2s;" value="{{ old('follow_up_date') }}">
                </div>
            </div>
        </div>

        {{-- Rreshti 13: Tags --}}
        <div class="mb-4">
            <label class="form-label fw-semibold small" style="color: #374151;">Tags</label>
            <div class="input-group shadow-sm">
                <span class="input-group-text" style="background-color: #f3f4f6; border: 1px solid #d1d5db; border-right: none;"><i class="ri-price-tag-3-line" style="color: #6b7280;"></i></span>
                <input type="text" name="tags" class="form-control" style="border: 1px solid #d1d5db; border-left: none; background-color: #ffffff; transition: all 0.2s;" value="{{ old('tags') }}">
            </div>
        </div>

        {{-- Submit --}}
       <div class="d-flex justify-content-center mt-5 mb-3">
   <button
  type="submit"
  class="btn px-3 py-2 shadow border-0 fw-semibold"
  style="
    background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
    color: white;
    border-radius: 6px;
    transition: all 0.3s;
    letter-spacing: 0.3px;
    font-size: 1rem;
  "
>
  <i class="ri-save-line me-1"></i> Save Lead
</button>

</div>

    </form>
</div>
</div>
</div>

<style>
    .form-control:focus, .form-select:focus {
        background-color: #fff !important;
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.15) !important;
        transform: translateY(-1px);
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(30, 58, 138, 0.3) !important;
    }

    .input-group:focus-within {
        box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.15);
        border-radius: 0.25rem;
    }

    .input-group:focus-within .input-group-text {
        border-color: #3b82f6;
        background-color: #eff6ff;
    }

    .input-group:focus-within .form-control,
    .input-group:focus-within .form-select {
        border-color: #3b82f6;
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

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const leadTypeSelect = document.getElementById('leadTypeSelect');
        const organizationFields = document.getElementById('organizationFields');

        function toggleOrganizationFields() {
            if (leadTypeSelect.value === 'Company') {
                organizationFields.style.display = 'block';
            } else {
                organizationFields.style.display = 'none';
            }
        }

        toggleOrganizationFields();

        leadTypeSelect.addEventListener('change', toggleOrganizationFields);
    });
</script>

@endsection
