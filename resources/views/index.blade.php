@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Leads List</h2>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Company</th>
                <th>Status</th>
                <th>Priority</th>
                <th>Created</th>
            </tr>
        </thead>

        <tbody>
            @forelse($leads as $lead)
                <tr>
                    <td>{{ $lead->id }}</td>
                    <td>{{ $lead->first_name }} {{ $lead->last_name }}</td>
                    <td>{{ $lead->email ?? '-' }}</td>
                    <td>{{ $lead->phone ?? '-' }}</td>
                    <td>{{ $lead->organization_name ?? '-' }}</td>
                    <td>
                        <span class="badge bg-info">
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
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">No leads found</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $leads->links() }}
</div>
@endsection
