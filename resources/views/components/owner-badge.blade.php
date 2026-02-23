
<th>Owner</th>

<td>
    @if($lead->owner)
        <div class="d-flex align-items-center">
            <div style="
                width: 28px;
                height: 28px;
                border-radius: 50%;
                background: #4a5568;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-weight: 600;
                font-size: 0.75rem;
                margin-right: 8px;
            ">
                {{ substr($lead->owner->name, 0, 1) }}
            </div>
            <div>
                <div style="font-weight: 500; font-size: 0.875rem;">{{ $lead->owner->name }}</div>
                <span class="badge bg-{{ $lead->owner->getRoleBadgeColor() }}" style="font-size: 0.65rem;">
                    {{ ucfirst($lead->owner->role) }}
                </span>
            </div>
        </div>
    @else
        <span class="text-muted">-</span>
    @endif
</td>

{{-- For Dashboard Recent Leads/Customers --}}
<div class="d-flex align-items-center justify-content-between">
    <div class="d-flex align-items-center">
        <div style="
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            margin-right: 12px;
        ">
            {{ substr($lead->first_name, 0, 1) }}{{ substr($lead->last_name, 0, 1) }}
        </div>
        <div>
            <div style="font-weight: 600; color: #2d3748;">{{ $lead->first_name }} {{ $lead->last_name }}</div>
            <div style="font-size: 0.85rem; color: #718096;">{{ $lead->email }}</div>
            @if($lead->owner)
                <div class="mt-1">
                    <i class="ri-user-line" style="font-size: 0.75rem;"></i>
                    <span style="font-size: 0.75rem; color: #4a5568;">{{ $lead->owner->name }}</span>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Add Filter by Owner (for Admin/Manager) --}}
@if(Auth::check() && Auth::user()->canViewAll())
<div class="mb-3">
    <label for="ownerFilter" class="form-label fw-semibold" style="font-size: 0.875rem;">Filter by Owner</label>
    <select id="ownerFilter" class="form-select form-select-sm">
        <option value="">All Users</option>
        @foreach(\App\Models\User::all() as $user)
            <option value="{{ $user->id }}">{{ $user->name }} ({{ ucfirst($user->role) }})</option>
        @endforeach
    </select>
</div>

<script>
$('#ownerFilter').on('change', function() {
    var value = $(this).val();
    if (value) {
        table.column(6).search(value).draw();
    } else {
        table.column(6).search('').draw();
    }
});
</script>
@endif
