@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Edit User</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('users.index') }}">Users</a></li>
                    <li class="breadcrumb-item active">Edit User</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card" style="border: 1px solid #e2e8f0; border-radius: 6px; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);">
            <div class="card-body p-4">
                <form action="{{ route('users.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Name -->
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">
                            Full Name <span class="text-danger">*</span>
                        </label>
                        <input
                            type="text"
                            class="form-control @error('name') is-invalid @enderror"
                            id="name"
                            name="name"
                            value="{{ old('name', $user->name) }}"
                            required
                        >
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">
                            Email Address <span class="text-danger">*</span>
                        </label>
                        <input
                            type="email"
                            class="form-control @error('email') is-invalid @enderror"
                            id="email"
                            name="email"
                            value="{{ old('email', $user->email) }}"
                            required
                        >
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Role -->
                    <div class="mb-3">
                        <label for="role" class="form-label fw-semibold">
                            Role <span class="text-danger">*</span>
                        </label>
                        <select
                            class="form-select @error('role') is-invalid @enderror"
                            id="role"
                            name="role"
                            required
                        >
                            <option value="">Select Role</option>
                            <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Administrator</option>
                            <option value="manager" {{ old('role', $user->role) == 'manager' ? 'selected' : '' }}>Manager</option>
                            <option value="agent" {{ old('role', $user->role) == 'agent' ? 'selected' : '' }}>Sales Agent</option>
                        </select>
                        @error('role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">
                            New Password <small class="text-muted">(leave blank to keep current)</small>
                        </label>
                        <input
                            type="password"
                            class="form-control @error('password') is-invalid @enderror"
                            id="password"
                            name="password"
                        >
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Minimum 8 characters</small>
                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-semibold">
                            Confirm New Password
                        </label>
                        <input
                            type="password"
                            class="form-control"
                            id="password_confirmation"
                            name="password_confirmation"
                        >
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="ri-save-line me-1"></i> Update User
                        </button>
                        <a href="{{ route('users.index') }}" class="btn btn-secondary">
                            <i class="ri-close-line me-1"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- User Info Card -->
    <div class="col-lg-4">
        <div class="card" style="border: 1px solid #e2e8f0; border-radius: 6px; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);">
            <div class="card-body">
                <h5 class="card-title fw-semibold mb-3">User Information</h5>

                <div class="mb-3">
                    <small class="text-muted d-block mb-1">User ID</small>
                    <strong>#{{ $user->id }}</strong>
                </div>

                <div class="mb-3">
                    <small class="text-muted d-block mb-1">Current Role</small>
                    <span class="badge bg-{{ $user->getRoleBadgeColor() }}">
                        {{ $user->getRoleDisplayName() }}
                    </span>
                </div>

                <div class="mb-3">
                    <small class="text-muted d-block mb-1">Joined Date</small>
                    <strong>{{ $user->created_at->format('M d, Y') }}</strong>
                </div>

                <div class="mb-3">
                    <small class="text-muted d-block mb-1">Total Leads</small>
                    <strong>{{ $user->leads()->count() }}</strong>
                </div>

                <div class="mb-3">
                    <small class="text-muted d-block mb-1">Total Customers</small>
                    <strong>{{ $user->customers()->count() }}</strong>
                </div>

                @if($user->id === Auth::id())
                <div class="alert alert-warning mt-3 mb-0" style="font-size: 0.875rem;">
                    <i class="ri-alert-line me-1"></i> You are editing your own account
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
