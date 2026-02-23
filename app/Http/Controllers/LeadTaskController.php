<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\LeadTask;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeadTaskController extends Controller
{
    public function store(Request $request, Lead $lead)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:low,medium,high',
            'assigned_to' => 'required|exists:users,id',
            'due_date' => 'nullable|date',
        ]);

        $validated['lead_id'] = $lead->id;
        $validated['created_by'] = Auth::id();
        $validated['status'] = 'pending';

        LeadTask::create($validated);

        return redirect()->back()->with('success', 'Task created successfully!');
    }

    public function complete(LeadTask $task)
    {
        $task->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Task marked as completed!');
    }

    public function destroy(LeadTask $task)
    {
        $task->delete();
        return redirect()->back()->with('success', 'Task deleted successfully!');
    }
}
