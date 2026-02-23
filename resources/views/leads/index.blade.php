@extends('layouts.app')

@section('content')
<div class="row">
  <div class="col-12">
      <div class="page-title-box d-sm-flex align-items-center justify-content-between">
          <h4 class="mb-sm-0">List of Leads</h4>
          <div class="page-title-right">
              <ol class="breadcrumb m-0">
                  <li class="breadcrumb-item"><a href="{{ route('leads.index') }}">Leads</a></li>
                  <li class="breadcrumb-item active">List of Leads</li>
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
    #leadsTable {
        width: 100% !important;
        table-layout: fixed;
        visibility: hidden;
    }

    #leadsTable tbody tr {
        border-bottom: 2px solid #dee2e6;
    }

    #leadsTable tbody tr:hover {
        background-color: #f8f9fa;
    }

    #leadsTable thead th {
        background-color: #f8f9fa;
        border-bottom: 2px solid #dee2e6;
        font-weight: 600;
        color: #495057;
        padding: 12px;
        font-size: 14px;
    }

    #leadsTable tbody td {
        padding: 12px;
        vertical-align: middle;
        font-size: 14px;
        border-right: 1px solid #dee2e6;
    }

    #leadsTable tbody td:last-child {
        border-right: none;
    }

    .lead-checkbox {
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
                placeholder="Search leads..."
            >
        </div>

        <a href="{{ route('leads.create') }}" class="btn btn-primary">
            + Add a Lead
        </a>
    </div>
</div>

<!-- Bulk Action Bar (hidden by default) -->
<div id="bulkActionBar" class="mb-3" style="display: none;">
   <div class="alert alert-secondary d-flex justify-content-between align-items-center mb-0">
        <span class="fw-semibold">
            <i class="ri-checkbox-multiple-line me-2"></i>
            <span id="selectedCount">0</span> lead(s) selected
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
        <table id="leadsTable" class="table table-bordered align-middle w-100">
            <thead>
                <tr>
                    <th style="width: 50px; text-align: center;">
                        <input type="checkbox" id="selectAllCheckbox" />
                    </th>
                    <th style="width: 60px;">#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th style="width: 100px;">Status</th>
                    <th style="width: 100px;">Priority</th>
                    <th style="width: 110px;">Created</th>
                    <th style="width: 180px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($leads as $lead)
                    <tr>
                        <td style="text-align: center;">
                            <input type="checkbox" class="lead-checkbox" value="{{ $lead->id }}" />
                        </td>
                        <td>{{ $lead->id }}</td>
                        <td>{{ $lead->first_name }} {{ $lead->last_name }}</td>
                        <td>{{ $lead->email ?? '-' }}</td>
                        <td>{{ $lead->phone ?? '-' }}</td>
                        <td>
                            <span class="badge bg-{{
                                $lead->status == 'new' ? 'success' :
                                ($lead->status == 'lost' ? 'danger' : 'primary')
                            }}">
                                {{ ucfirst($lead->status) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge
                                {{ $lead->priority === 'high' ? 'bg-danger' :
                                   ($lead->priority === 'medium' ? 'bg-warning' : 'bg-success') }}">
                                {{ ucfirst($lead->priority) }}
                            </span>
                        </td>
                        <td>{{ $lead->created_at->format('d M Y') }}</td>
                        <td class="d-flex gap-1 flex-wrap">
                            <a href="{{ route('leads.show', $lead->id) }}" class="btn btn-sm btn-info">
                                <i class="ri-eye-line me-1"></i> View
                            </a>

                            <a href="{{ route('leads.edit', $lead->id) }}" class="btn btn-sm btn-warning">
                                <i class="ri-edit-line me-1"></i> Edit
                            </a>

                            {{-- Convert to Customer --}}
                            <button
                                type="button"
                                class="btn btn-sm btn-success convert-btn"
                                data-id="{{ $lead->id }}"
                            >
                                <i class="ri-user-add-line me-1"></i> Convert
                            </button>

                            <button
                                type="button"
                                class="btn btn-sm btn-danger delete-single-btn"
                                data-id="{{ $lead->id }}"
                                data-url="{{ route('leads.destroy', $lead->id) }}"
                            >
                                <i class="ri-delete-bin-line me-1"></i> Delete
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">No leads found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Laravel pagination fallback --}}
        <div style="display: none;">
            {{ $leads->links() }}
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        var table = $('#leadsTable').DataTable({
            pageLength: 10,
            lengthChange: false,
            autoWidth: false,
            language: {
                paginate: {
                    previous: "Prev",
                    next: "Next"
                },
                emptyTable: "No leads available"
            },
            dom: 'lrtip',
            initComplete: function () {
                $('#leadsTable').css('visibility', 'visible');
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
            $('.lead-checkbox:visible').prop('checked', isChecked);
            updateBulkActionBar();
        });

        // Individual checkbox change
        $(document).on('change', '.lead-checkbox', function() {
            updateBulkActionBar();
            updateSelectAllCheckbox();
        });

        // Update select all checkbox state
        function updateSelectAllCheckbox() {
            var totalVisible = $('.lead-checkbox:visible').length;
            var totalChecked = $('.lead-checkbox:visible:checked').length;
            $('#selectAllCheckbox').prop('checked', totalVisible > 0 && totalVisible === totalChecked);
        }

        // Update bulk action bar
        function updateBulkActionBar() {
            var selectedCount = $('.lead-checkbox:checked').length;
            $('#selectedCount').text(selectedCount);

            if (selectedCount > 0) {
                $('#bulkActionBar').slideDown(200);
            } else {
                $('#bulkActionBar').slideUp(200);
            }
        }

        // Redraw event to update checkboxes after pagination
        table.on('draw', function() {
            updateSelectAllCheckbox();
            updateBulkActionBar();
        });


        // DELETE SELECTED (BULK DELETE)

        $('#deleteSelectedBtn').on('click', function() {
            var selectedIds = [];
            $('.lead-checkbox:checked').each(function() {
                selectedIds.push($(this).val());
            });

            if (selectedIds.length === 0) {
                alert('Please select at least one lead to delete.');
                return;
            }

            if (confirm('Are you sure you want to delete ' + selectedIds.length + ' selected lead(s)?')) {
                // Krijohet form dinamike
                var form = $('<form>', {
                    method: 'POST',
                    action: '{{ route("leads.bulk-delete") }}'
                });

                // CSRF token
                form.append($('<input>', {
                    type: 'hidden',
                    name: '_token',
                    value: '{{ csrf_token() }}'
                }));

                // Method DELETE
                form.append($('<input>', {
                    type: 'hidden',
                    name: '_method',
                    value: 'DELETE'
                }));

                // Shto çdo ID te zgjedhur si input hidden
                $.each(selectedIds, function(index, id) {
                    form.append($('<input>', {
                        type: 'hidden',
                        name: 'lead_ids[]',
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

            if (confirm('Are you sure you want to delete this lead?')) {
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


        // CONVERT TO CUSTOMER
        $(document).on('click', '.convert-btn', function() {
            var leadId = $(this).data('id');

            if (confirm('Are you sure you want to convert this lead to customer?')) {
                var form = $('<form>', {
                    method: 'POST',
                    action: '/leads/' + leadId + '/convert'
                });

                form.append($('<input>', {
                    type: 'hidden',
                    name: '_token',
                    value: '{{ csrf_token() }}'
                }));

                $('body').append(form);
                form.submit();
            }
        });
    });
</script>

@endsection
