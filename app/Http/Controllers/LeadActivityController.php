<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\LeadActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeadActivityController extends Controller
{
    public function store(Request $request, Lead $lead)
    {
        $validated = $request->validate([
            'type' => 'required|in:note,call,email,meeting,sms,status_change,other',
            'subject' => 'nullable|string|max:255',
            'description' => 'required|string',
            'activity_date' => 'nullable|date',
        ]);

        $validated['lead_id'] = $lead->id;
        $validated['user_id'] = Auth::id();
        $validated['activity_date'] = $validated['activity_date'] ?? now();

        LeadActivity::create($validated);

        return redirect()->back()->with('success', 'Activity added successfully!');
    }

    public function destroy(LeadActivity $activity)
    {
        $activity->delete();
        return redirect()->back()->with('success', 'Activity deleted successfully!');
    }
}
