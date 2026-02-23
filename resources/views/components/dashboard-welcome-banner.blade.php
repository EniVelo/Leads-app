@php
    $user = Auth::user();
    $greeting = 'Welcome back';
    $description = '';

    if ($user->isAdmin()) {
        $description = 'You have full administrative access. Manage users, leads, and customers across the entire system.';
    } elseif ($user->isManager()) {
        $description = 'You can view and manage all leads and customers in the system.';
    } else {
        $description = 'Here\'s an overview of your leads and customers.';
    }
@endphp

<!-- Welcome Header with Role-Based Message -->
<div class="row mb-4">
    <div class="col-12">
        <div class="welcome-card" style="
            background: linear-gradient(135deg, #1a365d 0%, #2c5282 100%);
            border-radius: 8px;
            padding: 2rem;
            color: white;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        ">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="d-flex align-items-center mb-2">
                        <h2 class="mb-0 fw-semibold" style="font-size: 1.75rem; color: #ffffff;">
                            {{ $greeting }}, {{ $user->name }}
                        </h2>
                        <span class="badge bg-{{ $user->getRoleBadgeColor() }} ms-3" style="padding: 0.4rem 0.8rem; font-size: 0.875rem;">
                            {{ $user->getRoleDisplayName() }}
                        </span>
                    </div>
                    <p class="mb-0" style="font-size: 0.95rem; opacity: 0.85;">
                        {{ $description }}
                    </p>

                    {{-- Show scope indicator for agents --}}
                    @if($user->isAgent())
                        <div class="mt-2">
                            <small style="opacity: 0.75;">
                                <i class="ri-information-line me-1"></i>
                                You are viewing your personal data only
                            </small>
                        </div>
                    @endif
                </div>
                <div class="text-end">
                    <div style="font-size: 0.875rem; opacity: 0.75;">{{ now()->format('l, F j, Y') }}</div>

                    {{-- Quick Actions based on role --}}
                    <div class="mt-3">
                        @if($user->isAdmin())
                            <a href="{{ route('users.create') }}" class="btn btn-light btn-sm me-2">
                                <i class="ri-user-add-line me-1"></i> Add User
                            </a>
                        @endif
                        <a href="{{ route('leads.create') }}" class="btn btn-light btn-sm">
                            <i class="ri-add-line me-1"></i> New Lead
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Role-Specific Quick Stats Banner--}}
@if($user->isAdmin())
<div class="alert alert-info d-flex align-items-center mb-4" style="background: #ebf8ff; border-color: #bee3f8;">
    <i class="ri-shield-user-line me-2" style="font-size: 1.5rem; color: #3182ce;"></i>
    <div>
        <strong>Admin Dashboard</strong> -
        You are viewing system-wide statistics for all {{ \App\Models\User::count() }} users.
    </div>
</div>
@elseif($user->isManager())
<div class="alert alert-warning d-flex align-items-center mb-4" style="background: #fffaf0; border-color: #feebc8;">
    <i class="ri-team-line me-2" style="font-size: 1.5rem; color: #ed8936;"></i>
    <div>
        <strong>Manager View</strong> -
        You can view and manage all team data across {{ \App\Models\User::where('role', 'agent')->count() }} agents.
    </div>
</div>
@else
<div class="alert alert-success d-flex align-items-center mb-4" style="background: #f0fff4; border-color: #c6f6d5;">
    <i class="ri-user-line me-2" style="font-size: 1.5rem; color: #38a169;"></i>
    <div>
        <strong>My Performance</strong> -
        Viewing your personal leads and customers. Keep up the great work!
    </div>
</div>
@endif
