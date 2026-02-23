@extends('layouts.app')

@section('content')
<div class="row">
  <div class="col-12">
      <div class="page-title-box d-sm-flex align-items-center justify-content-between">
          <h4 class="mb-sm-0">Manage Users</h4>
          <div class="page-title-right">
              <ol class="breadcrumb m-0">
                  <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                  <li class="breadcrumb-item active">Users</li>
              </ol>
          </div>
      </div>
  </div>
</div>

<div class="row mb-3">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div class="input-group" style="max-width: 300px;">
            <span class="input-group-text">
                <i class="ri-search-line"></i>
            </span>
            <input
                type="search"
                id="tableSearch"
                class="form-control form-control-sm"
                placeholder="Search users..."
            >
        </div>

        <a href="{{ route('users.create') }}" class="btn btn-primary">
            <i class="ri-user-add-line me-1"></i> Add User
        </a>
    </div>
</div>

<!-- Bulk Action Bar (hidden by default) -->
<div id="bulkActionBar" class="mb-3" style="display: none;">
    <div class="alert alert-secondary d-flex justify-content-between align-items-center mb-0">
        <span class="fw-semibold">
            <i class="ri-checkbox-multiple-line me-2"></i>
            <span id="selectedCount">0</span> user(s) selected
        </span>
        <button type="button" class="btn btn-danger btn-sm" id="deleteSelectedBtn">
            <i class="ri-delete-bin-line me-1"></i>Delete Selected
        </button>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card" style="border: 1px solid #e2e8f0; border-radius: 6px; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);">
    <div class="card-body">
        <table id="usersTable" class="table table-hover align-middle">
            <thead style="background-color: #f7fafc;">
                <tr>
                    <th style="width: 50px; text-align: center;">
                        <input type="checkbox" id="selectAllCheckbox" style="width: 18px; height: 18px; cursor: pointer;" />
                    </th>
                    <th style="width: 60px;">#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th style="width: 120px;">Role</th>
                    <th style="width: 100px;">Leads</th>
                    <th style="width: 120px;">Customers</th>
                    <th style="width: 110px;">Joined</th>
                    <th style="width: 180px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td style="text-align: center;">
                            <input type="checkbox" class="user-checkbox" value="{{ $user->id }}" style="width: 18px; height: 18px; cursor: pointer;" />
                        </td>
                        <td>{{ $user->id }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div style="
                                    width: 36px;
                                    height: 36px;
                                    border-radius: 6px;
                                    background: #4a5568;
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    color: white;
                                    font-weight: 600;
                                    font-size: 0.8125rem;
                                    margin-right: 12px;
                                ">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                                <span style="font-weight: 500;">{{ $user->name }}</span>
                            </div>
                        </td>
                        <td style="color: #718096;">{{ $user->email }}</td>
                        <td>
                            <span class="badge bg-{{ $user->getRoleBadgeColor() }}" style="padding: 0.35rem 0.75rem; font-size: 0.75rem;">
                                {{ $user->getRoleDisplayName() }}
                            </span>
                        </td>
                        <td style="text-align: center;">{{ $user->leads()->count() }}</td>
                        <td style="text-align: center;">{{ $user->customers()->count() }}</td>
                        <td style="color: #718096;">{{ $user->created_at->format('d M Y') }}</td>
                        <td class="d-flex gap-1 flex-wrap">
                            <a href="{{ route('users.show', $user->id) }}" class="btn btn-sm btn-info">
                                <i class="ri-eye-line me-1"></i> View
                            </a>

                            <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-warning">
                                <i class="ri-edit-line me-1"></i> Edit
                            </a>

                            @if($user->id !== auth()->id())
                            <button
                                type="button"
                                class="btn btn-sm btn-danger delete-single-btn"
                                data-id="{{ $user->id }}"
                                data-url="{{ route('users.destroy', $user->id) }}"
                            >
                                <i class="ri-delete-bin-line me-1"></i> Delete
                            </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">No users found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-3">
            {{ $users->links() }}
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        // Select all checkbox
        $('#selectAllCheckbox').on('change', function() {
            var isChecked = $(this).prop('checked');
            $('.user-checkbox').prop('checked', isChecked);
            updateBulkActionBar();
        });

        // Individual checkbox change
        $(document).on('change', '.user-checkbox', function() {
            updateBulkActionBar();
            updateSelectAllCheckbox();
        });

        // Update select all checkbox state
        function updateSelectAllCheckbox() {
            var total = $('.user-checkbox').length;
            var checked = $('.user-checkbox:checked').length;
            $('#selectAllCheckbox').prop('checked', total > 0 && total === checked);
        }

        // Update bulk action bar
        function updateBulkActionBar() {
            var selectedCount = $('.user-checkbox:checked').length;
            $('#selectedCount').text(selectedCount);

            if (selectedCount > 0) {
                $('#bulkActionBar').slideDown(200);
            } else {
                $('#bulkActionBar').slideUp(200);
            }
        }

        // Search functionality
        $('#tableSearch').on('keyup', function() {
            var value = $(this).val().toLowerCase();
            $('#usersTable tbody tr').filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
            });
        });

        // Bulk delete
        $('#deleteSelectedBtn').on('click', function() {
            var selectedIds = [];
            $('.user-checkbox:checked').each(function() {
                selectedIds.push($(this).val());
            });

            if (selectedIds.length === 0) {
                alert('Please select at least one user to delete.');
                return;
            }

            if (confirm('Are you sure you want to delete ' + selectedIds.length + ' selected user(s)?')) {
                var form = $('<form>', {
                    method: 'POST',
                    action: '{{ route("users.bulk-delete") }}'
                });

                form.append($('<input>', {
                    type: 'hidden',
                    name: '_token',
                    value: '{{ csrf_token() }}'
                }));

                form.append($('<input>', {
                    type: 'hidden',
                    name: '_method',
                    value: 'DELETE'
                }));

                $.each(selectedIds, function(index, id) {
                    form.append($('<input>', {
                        type: 'hidden',
                        name: 'user_ids[]',
                        value: id
                    }));
                });

                $('body').append(form);
                form.submit();
            }
        });

        // Single delete
        $(document).on('click', '.delete-single-btn', function() {
            var url = $(this).data('url');

            if (confirm('Are you sure you want to delete this user?')) {
                var form = $('<form>', {
                    method: 'POST',
                    action: url
                });

                form.append($('<input>', {
                    type: 'hidden',
                    name: '_token',
                    value: '{{ csrf_token() }}'
                }));

                form.append($('<input>', {
                    type: 'hidden',
                    name: '_method',
                    value: 'DELETE'
                }));

                $('body').append(form);
                form.submit();
            }
        });
    });
</script>
@endsection
