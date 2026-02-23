@extends('layouts.app')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Lead Details</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('leads.index') }}">Leads</a></li>
                    <li class="breadcrumb-item active">{{ $lead->first_name }} {{ $lead->last_name }}</li>
                </ol>
            </div>
        </div>
    </div>
</div>

@php
    $priorityColors = [
        'high' => 'danger',
        'medium' => 'warning',
        'low' => 'info',
    ];
    $priorityColor = $priorityColors[strtolower($lead->priority)] ?? 'secondary';

    $statusColors = [
        'new' => 'primary',
        'contacted' => 'info',
        'qualified' => 'success',
        'lost' => 'danger',
        'converted' => 'success',
    ];
    $statusColor = $statusColors[strtolower($lead->status)] ?? 'secondary';
@endphp

<div class="container-fluid">
    <div class="row">
        <!-- Left Column - Lead Info -->
        <div class="col-xl-4">
            <div class="card">
                <div class="card-header bg-{{ $priorityColor }} bg-opacity-10">
                    <h5 class="card-title mb-0">
                        <i class="ri-user-line me-2"></i>Lead Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="mx-auto mb-3" style="width: 80px; height: 80px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 2rem; font-weight: 600;">
                            {{ substr($lead->first_name, 0, 1) }}{{ substr($lead->last_name, 0, 1) }}
                        </div>
                        <h4 class="mb-1">{{ $lead->first_name }} {{ $lead->last_name }}</h4>
                        @if($lead->job_title)
                            <p class="text-muted mb-2">{{ $lead->job_title }}</p>
                        @endif
                        @if($lead->organization_name)
                            <p class="text-muted"><i class="ri-building-line me-1"></i>{{ $lead->organization_name }}</p>
                        @endif
                        <div class="d-flex gap-2 justify-content-center mt-3">
                            <span class="badge bg-{{ $statusColor }} px-3 py-2">{{ ucfirst($lead->status) }}</span>
                            <span class="badge bg-{{ $priorityColor }} px-3 py-2">{{ ucfirst($lead->priority) }} Priority</span>
                        </div>
                    </div>

                    <hr>

                    <!-- Contact Info -->
                    <div class="mb-3">
                        <h6 class="text-muted mb-3"><i class="ri-contacts-line me-1"></i>Contact Information</h6>

                        @if($lead->email)
                        <div class="d-flex align-items-center mb-2">
                            <i class="ri-mail-line me-2 text-primary"></i>
                            <a href="mailto:{{ $lead->email }}">{{ $lead->email }}</a>
                        </div>
                        @endif

                        @if($lead->phone)
                        <div class="d-flex align-items-center mb-2">
                            <i class="ri-phone-line me-2 text-success"></i>
                            <a href="tel:{{ $lead->phone }}">{{ $lead->phone }}</a>
                        </div>
                        @endif

                        @if($lead->address)
                        <div class="d-flex align-items-start mb-2">
                            <i class="ri-map-pin-line me-2 text-danger mt-1"></i>
                            <div>
                                {{ $lead->address }}<br>
                                @if($lead->city || $lead->state)
                                    {{ $lead->city }}@if($lead->city && $lead->state), @endif{{ $lead->state }}<br>
                                @endif
                                @if($lead->postal_code)
                                    {{ $lead->postal_code }}
                                @endif
                                @if($lead->country)
                                    <br>{{ $lead->country }}
                                @endif
                            </div>
                        </div>
                        @endif
                    </div>

                    <hr>

                    <!-- Additional Info -->
                   <div class="mb-3">
    <h6 class="text-muted mb-3"><i class="ri-information-line me-1"></i>Additional Details</h6>

    @if($lead->industry)
    <div class="d-flex justify-content-between mb-2">
        <span class="text-muted">Industry:</span>
        <span class="fw-medium">{{ $lead->industry }}</span>
    </div>
    @endif

    @if($lead->lead_type)
    <div class="d-flex justify-content-between mb-2">
        <span class="text-muted">Lead Type:</span>
        <span class="fw-medium">{{ $lead->lead_type }}</span>
    </div>
    @endif

    @if($lead->source)
    <div class="d-flex justify-content-between mb-2">
        <span class="text-muted">Source:</span>
        <span class="fw-medium">{{ $lead->source }}</span>
    </div>
    @endif

    @if($lead->lead_score)
    <div class="d-flex justify-content-between mb-2">
        <span class="text-muted">Lead Score:</span>
        <span class="fw-medium">{{ $lead->lead_score }}/100</span>
    </div>
    @endif

    @if($lead->owner)
    <div class="d-flex justify-content-between mb-2">
        <span class="text-muted">Owner:</span>
        <span class="fw-medium">{{ $lead->owner->name }}</span>
    </div>
    @endif

    <div class="d-flex justify-content-between mb-2">
        <span class="text-muted">Created:</span>
        <span class="fw-medium">{{ $lead->created_at->format('M d, Y') }}</span>
    </div>
</div>


                    <!-- Action Buttons -->
                    <div class="d-grid gap-2 mt-4">
                        <a href="{{ route('leads.edit', $lead->id) }}" class="btn btn-primary">
                            <i class="ri-edit-line me-1"></i> Edit Lead
                        </a>
                        @if($lead->status !== 'converted')
                        <form action="{{ route('leads.convert', $lead->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-success w-100" onclick="return confirm('Convert this lead to customer?')">
                                <i class="ri-user-add-line me-1"></i> Convert to Customer
                            </button>
                        </form>
                        @endif
                        <a href="{{ route('leads.index') }}" class="btn btn-outline-secondary">
                            <i class="ri-arrow-left-line me-1"></i> Back to Leads
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - Tabs -->
        <div class="col-xl-8">
            <!-- Nav Tabs -->
            <ul class="nav nav-tabs nav-tabs-custom nav-success mb-3" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#overview" role="tab">
                        <i class="ri-dashboard-line me-1"></i>Overview
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#activities" role="tab">
                        <i class="ri-history-line me-1"></i>Activities
                        <span class="badge bg-primary ms-1">{{ $lead->activities->count() }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#attachments" role="tab">
                        <i class="ri-attachment-2 me-1"></i>Files
                        <span class="badge bg-info ms-1">{{ $lead->attachments->count() }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#tasks" role="tab">
                        <i class="ri-task-line me-1"></i>Tasks
                        <span class="badge bg-warning ms-1">{{ $lead->tasks->where('status', '!=', 'completed')->count() }}</span>
                    </a>
                </li>
            </ul>

            <!-- Tab Content -->
            <div class="tab-content">
                <!-- Overview Tab -->
                <div class="tab-pane active" id="overview" role="tabpanel">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Lead Overview</h5>
                        </div>
                        <div class="card-body">
                            @if($lead->notes)
                            <div class="alert alert-info">
                                <h6 class="alert-heading"><i class="ri-sticky-note-line me-1"></i>Notes</h6>
                                <p class="mb-0">{{ $lead->notes }}</p>
                            </div>
                            @endif

                            <!-- Quick Stats -->
                            <div class="row g-3 mb-4">
                                <div class="col-md-4">
                                    <div class="card card-animate border">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <p class="text-uppercase fw-medium text-muted mb-1">Total Activities</p>
                                                    <h4 class="mb-0">{{ $lead->activities->count() }}</h4>
                                                </div>
                                                <div class="avatar-sm flex-shrink-0">
                                                    <span class="avatar-title bg-primary-subtle rounded fs-3">
                                                        <i class="ri-history-line text-primary"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="card card-animate border">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <p class="text-uppercase fw-medium text-muted mb-1">Pending Tasks</p>
                                                    <h4 class="mb-0">{{ $lead->tasks->where('status', '!=', 'completed')->count() }}</h4>
                                                </div>
                                                <div class="avatar-sm flex-shrink-0">
                                                    <span class="avatar-title bg-warning-subtle rounded fs-3">
                                                        <i class="ri-task-line text-warning"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="card card-animate border">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <p class="text-uppercase fw-medium text-muted mb-1">Attachments</p>
                                                    <h4 class="mb-0">{{ $lead->attachments->count() }}</h4>
                                                </div>
                                                <div class="avatar-sm flex-shrink-0">
                                                    <span class="avatar-title bg-info-subtle rounded fs-3">
                                                        <i class="ri-attachment-2 text-info"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Recent Activity -->
                            <h6 class="mb-3">Recent Activity</h6>
                            @if($lead->activities->take(5)->count() > 0)
                            <div class="list-group">
                                @foreach($lead->activities->take(5) as $activity)
                                <div class="list-group-item">
                                    <div class="d-flex align-items-start">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="avatar-xs">
                                                <span class="avatar-title bg-{{ $activity->color }}-subtle rounded-circle">
                                                    <i class="{{ $activity->icon }} text-{{ $activity->color }}"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">{{ $activity->subject ?? ucfirst($activity->type) }}</h6>
                                            @if($activity->description)
                                            <p class="text-muted mb-1">{{ Str::limit($activity->description, 100) }}</p>
                                            @endif
                                            <small class="text-muted">
                                                <i class="ri-time-line me-1"></i>{{ $activity->activity_date->diffForHumans() }}
                                                <span class="mx-1">•</span>
                                                <i class="ri-user-line me-1"></i>{{ $activity->user->name }}
                                            </small>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @else
                            <p class="text-muted text-center py-4">No recent activity</p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Activities Tab -->
                <div class="tab-pane" id="activities" role="tabpanel">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Activity Timeline</h5>
                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addActivityModal">
                                <i class="ri-add-line me-1"></i>Add Activity
                            </button>
                        </div>
                        <div class="card-body">
                            @if($lead->activities->count() > 0)
                            <div class="timeline">
                                @foreach($lead->activities as $activity)
                                <div class="timeline-item mb-4">
                                    <div class="d-flex">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="avatar-sm">
                                                <span class="avatar-title bg-{{ $activity->color }}-subtle rounded-circle">
                                                    <i class="{{ $activity->icon }} text-{{ $activity->color }}"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="card border mb-0">
                                                <div class="card-body">
                                                    <div class="d-flex justify-content-between mb-2">
                                                        <h6 class="mb-0">{{ $activity->subject ?? ucfirst($activity->type) }}</h6>
                                                        <span class="badge bg-{{ $activity->color }}">{{ ucfirst($activity->type) }}</span>
                                                    </div>
                                                    @if($activity->description)
                                                    <p class="text-muted mb-2">{{ $activity->description }}</p>
                                                    @endif
                                                    <small class="text-muted">
                                                        <i class="ri-time-line me-1"></i>{{ $activity->activity_date->format('M d, Y - h:i A') }}
                                                        <span class="mx-2">•</span>
                                                        <i class="ri-user-line me-1"></i>{{ $activity->user->name }}
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @else
                            <div class="text-center py-5">
                                <i class="ri-history-line display-4 text-muted"></i>
                                <p class="text-muted mt-3">No activities yet. Add your first activity!</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Attachments Tab -->
                <div class="tab-pane" id="attachments" role="tabpanel">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Attachments</h5>
                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#uploadFileModal">
                                <i class="ri-upload-2-line me-1"></i>Upload File
                            </button>
                        </div>
                        <div class="card-body">
                            @if($lead->attachments->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead>
                                        <tr>
                                            <th>File</th>
                                            <th>Size</th>
                                            <th>Uploaded By</th>
                                            <th>Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($lead->attachments as $attachment)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <i class="{{ $attachment->icon }} fs-4 me-2"></i>
                                                    <div>
                                                        <h6 class="mb-0">{{ $attachment->file_name }}</h6>
                                                        @if($attachment->description)
                                                        <small class="text-muted">{{ $attachment->description }}</small>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td>{{ $attachment->formatted_size }}</td>
                                            <td>{{ $attachment->user->name }}</td>
                                            <td>{{ $attachment->created_at->format('M d, Y') }}</td>
                                            <td>
                                                <a href="{{ route('leads.attachments.download', $attachment->id) }}" class="btn btn-sm btn-soft-primary">
                                                    <i class="ri-download-2-line"></i>
                                                </a>
                                                <form action="{{ route('leads.attachments.destroy', $attachment->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-soft-danger" onclick="return confirm('Delete this file?')">
                                                        <i class="ri-delete-bin-line"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @else
                            <div class="text-center py-5">
                                <i class="ri-folder-open-line display-4 text-muted"></i>
                                <p class="text-muted mt-3">No files attached yet. Upload your first file!</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Tasks Tab -->
                <div class="tab-pane" id="tasks" role="tabpanel">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Tasks & Reminders</h5>
                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addTaskModal">
                                <i class="ri-add-line me-1"></i>Add Task
                            </button>
                        </div>
                        <div class="card-body">
                            @if($lead->tasks->count() > 0)
                            <div class="task-list">
                                @foreach($lead->tasks as $task)
                                <div class="card border mb-3">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div>
                                                <h6 class="mb-1">{{ $task->title }}</h6>
                                                @if($task->description)
                                                <p class="text-muted mb-2">{{ $task->description }}</p>
                                                @endif
                                            </div>
                                            <div class="d-flex gap-1">
                                                <span class="badge bg-{{ $task->priority_color }}">{{ ucfirst($task->priority) }}</span>
                                                <span class="badge bg-{{ $task->status_color }}">{{ ucfirst(str_replace('_', ' ', $task->status)) }}</span>
                                            </div>
                                        </div>

                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <small class="text-muted">
                                                    <i class="ri-user-line me-1"></i>{{ $task->assignedTo->name }}
                                                    @if($task->due_date)
                                                    <span class="mx-2">•</span>
                                                    <i class="ri-calendar-line me-1"></i>
                                                    <span class="{{ $task->isOverdue() ? 'text-danger fw-bold' : '' }}">
                                                        Due: {{ $task->due_date->format('M d, Y') }}
                                                    </span>
                                                    @endif
                                                </small>
                                            </div>

                                            <div class="btn-group btn-group-sm">
                                                @if($task->status !== 'completed')
                                                <form action="{{ route('leads.tasks.complete', $task->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-soft-success" title="Mark as complete">
                                                        <i class="ri-check-line"></i>
                                                    </button>
                                                </form>
                                                @endif
                                                <form action="{{ route('leads.tasks.destroy', $task->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-soft-danger" onclick="return confirm('Delete this task?')" title="Delete">
                                                        <i class="ri-delete-bin-line"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @else
                            <div class="text-center py-5">
                                <i class="ri-task-line display-4 text-muted"></i>
                                <p class="text-muted mt-3">No tasks yet. Create your first task!</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Activity Modal -->
<div class="modal fade" id="addActivityModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('leads.activities.store', $lead->id) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add Activity</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Activity Type *</label>
                        <select name="type" class="form-select" required>
                            <option value="note">Note</option>
                            <option value="call">Call</option>
                            <option value="email">Email</option>
                            <option value="meeting">Meeting</option>
                            <option value="sms">SMS</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subject</label>
                        <input type="text" name="subject" class="form-control" placeholder="Brief summary">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description *</label>
                        <textarea name="description" class="form-control" rows="4" required placeholder="Activity details..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date & Time</label>
                        <input type="datetime-local" name="activity_date" class="form-control" value="{{ now()->format('Y-m-d\TH:i') }}">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Activity</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Upload File Modal -->
<div class="modal fade" id="uploadFileModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('leads.attachments.store', $lead->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Upload File</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">File *</label>
                        <input type="file" name="file" class="form-control" required>
                        <small class="text-muted">Max file size: 10MB</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <input type="text" name="description" class="form-control" placeholder="Optional description">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Upload File</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Task Modal -->
<div class="modal fade" id="addTaskModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('leads.tasks.store', $lead->id) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add Task</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Title *</label>
                        <input type="text" name="title" class="form-control" required placeholder="Task title">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Task details..."></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Priority *</label>
                            <select name="priority" class="form-select" required>
                                <option value="low">Low</option>
                                <option value="medium" selected>Medium</option>
                                <option value="high">High</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Assign To *</label>
                            <select name="assigned_to" class="form-select" required>
                                <option value="{{ Auth::id() }}">Me</option>
                                @foreach(\App\Models\User::all() as $user)
                                    @if($user->id !== Auth::id())
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Due Date</label>
                        <input type="datetime-local" name="due_date" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Task</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
