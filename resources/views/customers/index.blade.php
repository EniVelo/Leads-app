@extends('layouts.app')

@section('content')
<div class="row">
  <div class="col-12">
      <div class="page-title-box d-sm-flex align-items-center justify-content-between">
          <h4 class="mb-sm-0">List of Customers</h4>
          <div class="page-title-right">
              <ol class="breadcrumb m-0">
                  <li class="breadcrumb-item"><a href="{{ route('customers.index') }}">Customers</a></li>
                  <li class="breadcrumb-item active">List of Customers</li>
              </ol>
          </div>
      </div>
  </div>
</div>

<!-- DataTables CSS & JS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

<style>
    #customersTable {
        width: 100% !important;
        table-layout: fixed;
        visibility: hidden;
    }

    #customersTable tbody tr {
        border-bottom: 2px solid #dee2e6;
    }

    #customersTable tbody tr:hover {
        background-color: #f8f9fa;
    }

    #customersTable thead th {
        background-color: #f8f9fa;
        border-bottom: 2px solid #dee2e6;
        font-weight: 600;
        color: #495057;
        padding: 12px;
        font-size: 14px;
    }

    #customersTable tbody td {
        padding: 12px;
        vertical-align: middle;
        font-size: 14px;
        border-right: 1px solid #dee2e6;
    }

    #customersTable tbody td:last-child {
        border-right: none;
    }

    .customer-checkbox {
        width: 18px;
        height: 18px;
        cursor: pointer;
    }

    #selectAllCheckbox {
        width: 18px;
        height: 18px;
        cursor: pointer;
    }

    .card {
        border: 1px solid #dee2e6;
        border-radius: 4px;
    }

    .card-body {
        padding: 1.5rem;
    }
</style>

<div class="row mb-3">
    <div class="col-12 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
        <!-- Search input -->
        <div class="input-group" style="max-width: 300px;">
            <span class="input-group-text">
                <i class="ri-search-line"></i>
            </span>
            <input
                type="search"
                id="tableSearch"
                class="form-control form-control-sm"
                placeholder="Search customers..."
            >
        </div>

        <a href="{{ route('customers.create') }}" class="btn btn-primary">
            + Add Customer
        </a>
    </div>
</div>

<!-- Bulk Action Bar (hidden by default) -->
<div id="bulkActionBar" class="mb-3" style="display: none;">
    <div class="alert alert-secondary d-flex justify-content-between align-items-center mb-0">
        <span class="fw-semibold">
            <i class="ri-checkbox-multiple-line me-2"></i>
            <span id="selectedCount">0</span> customer(s) selected
        </span>
        <button type="button" class="btn btn-danger btn-sm" id="deleteSelectedBtn">
            <i class="ri-delete-bin-line me-1"></i>Delete Selected
        </button>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card">
    <div class="card-body">
        <table id="customersTable" class="table table-bordered align-middle w-100">
            <thead>
                <tr>
                    <th style="width: 50px; text-align: center;">
                        <input type="checkbox" id="selectAllCheckbox" />
                    </th>
                    <th style="width: 60px;">#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Organization</th>
                    <th>Owner</th>
                    <th style="width: 110px;">Created</th>
                    <th style="width: 180px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $customer)
                    <tr>
                        <td style="text-align: center;">
                            <input type="checkbox" class="customer-checkbox" value="{{ $customer->id }}" />
                        </td>
                        <td>{{ $customer->id }}</td>
                        <td>{{ $customer->first_name }} {{ $customer->last_name }}</td>
                        <td>{{ $customer->email ?? '-' }}</td>
                        <td>{{ $customer->phone ?? '-' }}</td>
                        <td>{{ $customer->organization_name ?? '-' }}</td>
                        <td>{{ $customer->owner->name ?? '-' }}</td>
                        <td>{{ $customer->created_at->format('d M Y') }}</td>
                        <td class="d-flex gap-1 flex-wrap">
                            <a href="{{ route('customers.show', $customer->id) }}" class="btn btn-sm btn-info">
                                <i class="ri-eye-line me-1"></i> View
                            </a>

                            <a href="{{ route('customers.edit', $customer->id) }}" class="btn btn-sm btn-warning">
                                <i class="ri-edit-line me-1"></i> Edit
                            </a>

                            <button
                                type="button"
                                class="btn btn-sm btn-danger delete-single-btn"
                                data-id="{{ $customer->id }}"
                                data-url="{{ route('customers.destroy', $customer->id) }}"
                            >
                                <i class="ri-delete-bin-line me-1"></i> Delete
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">No customers found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Laravel pagination fallback --}}
        @if(method_exists($customers, 'links'))
        <div style="display: none;">
            {{ $customers->links() }}
        </div>
        @endif
    </div>
</div>

<script>
    $(document).ready(function() {
        var table = $('#customersTable').DataTable({
            pageLength: 10,
            lengthChange: false,
            autoWidth: false,
            language: {
                paginate: {
                    previous: "Prev",
                    next: "Next"
                },
                emptyTable: "No customers available"
            },
            dom: 'lrtip',
            initComplete: function () {
                $('#customersTable').css('visibility', 'visible');
            },
            columnDefs: [
                { orderable: false, targets: [0, 8] }
            ]
        });

        // Search input
        $('#tableSearch').on('keyup', function() {
            table.search(this.value).draw();
        });

        // Select all checkbox
        $('#selectAllCheckbox').on('change', function() {
            var isChecked = $(this).prop('checked');
            $('.customer-checkbox:visible').prop('checked', isChecked);
            updateBulkActionBar();
        });

        // Individual checkbox change
        $(document).on('change', '.customer-checkbox', function() {
            updateBulkActionBar();
            updateSelectAllCheckbox();
        });

        // Update select all checkbox state
        function updateSelectAllCheckbox() {
            var totalVisible = $('.customer-checkbox:visible').length;
            var totalChecked = $('.customer-checkbox:visible:checked').length;
            $('#selectAllCheckbox').prop('checked', totalVisible > 0 && totalVisible === totalChecked);
        }

        // Update bulk action bar
        function updateBulkActionBar() {
            var selectedCount = $('.customer-checkbox:checked').length;
            $('#selectedCount').text(selectedCount);

            if (selectedCount > 0) {
                $('#bulkActionBar').slideDown(200);
            } else {
                $('#bulkActionBar').slideUp(200);
            }
        }

        table.on('draw', function() {
            updateSelectAllCheckbox();
            updateBulkActionBar();
        });


        // DELETE SELECTED (BULK DELETE)

        $('#deleteSelectedBtn').on('click', function() {
            var selectedIds = [];
            $('.customer-checkbox:checked').each(function() {
                selectedIds.push($(this).val());
            });

            if (selectedIds.length === 0) {
                alert('Please select at least one customer to delete.');
                return;
            }

            if (confirm('Are you sure you want to delete ' + selectedIds.length + ' selected customer(s)?')) {
                var form = $('<form>', {
                    method: 'POST',
                    action: '{{ route("customers.bulk-delete") }}'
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
                        name: 'customer_ids[]',
                        value: id
                    }));
                });

                $('body').append(form);
                form.submit();
            }
        });


        // DELETE SINGLE

        $(document).on('click', '.delete-single-btn', function() {
            var url = $(this).data('url');

            if (confirm('Are you sure you want to delete this customer?')) {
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
