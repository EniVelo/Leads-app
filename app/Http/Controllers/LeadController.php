<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Customer;
use Illuminate\Support\Facades\Auth;

class LeadController extends Controller
{
    /**
     * Display a listing of leads based on user role
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->hasAnyRole(['admin', 'manager'])) {
            $leads = Lead::with('owner')->latest()->paginate(10);
        } else {
            $leads = $user->leads()->latest()->paginate(10);
        }

        return view('leads.index', compact('leads'));
    }

    /**
     * Show the form for creating a new lead
     */
    public function create()
    {
        $salesUsers = User::all();

        $numberOfEmployeesOptions = [
            '1-10',
            '11-50',
            '51-200',
            '201-500',
            '501-1000',
            '1000+'
        ];

        $marketSegmentOptions = [
            'Lower Income',
            'Middle Income',
            'Upper Income'
        ];

        $industryOptions = [
            'Automotive',
            'Banking',
            'Construction',
            'Consumer Goods',
            'Energy',
            'Telecommunications',
            'Other'
        ];

        $leadTypeOptions = [
            'Cold',
            'Warm',
            'Hot',
            'Referral',
            'Individual',
            'Company'
        ];

        $requestTypeOptions = [
            'Information',
            'Demo',
            'Quotation',
            'Support'
        ];

        return view('leads.create', compact(
            'salesUsers',
            'numberOfEmployeesOptions',
            'marketSegmentOptions',
            'industryOptions',
            'leadTypeOptions',
            'requestTypeOptions'
        ));
    }

    /**
     * Store a newly created lead
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'salutation' => 'nullable|string|max:10',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'gender' => 'nullable|in:male,female,other,prefer_not_to_say',
            'job_title' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:255',
            'organization_name' => 'nullable|string|max:255',
            'no_of_employees' => 'nullable|integer',
            'market_segment' => 'nullable|string|max:255',
            'industry' => 'nullable|string|max:255',
            'territory' => 'nullable|string|max:255',
            'lead_type' => 'nullable|string|max:255',
            'request_type' => 'nullable|string|max:255',
            'source' => 'nullable|string|max:255',
            'status' => 'required|in:new,contacted,qualified,lost',
            'priority' => 'required|in:low,medium,high',
            'owner_id' => 'nullable|exists:users,id',
            'notes' => 'nullable|string',
            'lead_score' => 'nullable|integer',
            'follow_up_date' => 'nullable|date',
            'tags' => 'nullable|string|max:255',
        ]);

        if (!isset($validated['owner_id'])) {
            $validated['owner_id'] = Auth::id();
        }

        Lead::create($validated);

        return redirect()->route('leads.create')
            ->with('success', 'Lead added successfully');
    }

    /**
     * Display the specified lead
     */
    public function show(Lead $lead)
    {
        $user = Auth::user();

        // Agents can only view their own leads
        if ($user->hasRole('agent') && $lead->owner_id !== $user->id) {
            abort(403, 'Unauthorized action.');
        }

        $lead->load([
            'owner',
            'activities.user',
            'attachments.user',
            'tasks.assignedTo',
            'tasks.createdBy'
        ]);

        return view('leads.show', compact('lead'));
    }

    /**
     * Show the form for editing the lead
     */
    public function edit(Lead $lead)
    {
        $user = Auth::user();

        // Agents can only edit their own leads
        if ($user->hasRole('agent') && $lead->owner_id !== $user->id) {
            abort(403, 'Unauthorized action.');
        }

        $salesUsers = User::all();
        return view('leads.edit', compact('lead', 'salesUsers'));
    }

    /**
     * Update the specified lead
     */
    public function update(Request $request, Lead $lead)
    {
        $user = Auth::user();

        // Agents can only update their own leads
        if ($user->hasRole('agent') && $lead->owner_id !== $user->id) {
            abort(403, 'Unauthorized action.');
        }

        $data = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'status' => 'required|in:new,contacted,qualified,lost',
            'priority' => 'required|in:low,medium,high',
            'notes' => 'nullable|string',
            'owner_id' => 'nullable|exists:users,id',
        ]);

        $lead->update($data);

        return redirect()->route('leads.index')->with('success', 'Lead updated successfully.');
    }

    /**
     * Remove the specified lead
     */
    public function destroy(Lead $lead)
    {
        $user = Auth::user();

        // Agents can only delete their own leads
        if ($user->hasRole('agent') && $lead->owner_id !== $user->id) {
            abort(403, 'Unauthorized action.');
        }

        $lead->delete();
        return redirect()->back()->with('success', 'Lead deleted successfully.');
    }

    /**
     * Bulk delete leads
     */
    public function bulkDelete(Request $request)
    {
        $user = Auth::user();
        $ids = $request->input('lead_ids', []);

        if (empty($ids)) {
            return redirect()->back()->with('error', 'No leads selected');
        }

        if ($user->hasAnyRole(['admin', 'manager'])) {
            // Admin & Manager can delete all
            Lead::whereIn('id', $ids)->delete();
        } else {
            // Agents can only delete their own
            Lead::whereIn('id', $ids)->where('owner_id', $user->id)->delete();
        }

        return redirect()->back()->with('success', 'Selected leads deleted successfully.');
    }

    /**
     * Convert lead to customer
     */
    public function convert($id)
    {
        $user = Auth::user();
        $lead = Lead::findOrFail($id);

        // Agents can only convert their own leads
        if ($user->hasRole('agent') && $lead->owner_id !== $user->id) {
            abort(403, 'Unauthorized action.');
        }

        $customer = new Customer();
        $customer->first_name = $lead->first_name;
        $customer->last_name = $lead->last_name;
        $customer->email = $lead->email;
        $customer->phone = $lead->phone;
        $customer->organization_name = $lead->organization_name;
        $customer->owner_id = $lead->owner_id;
        $customer->save();

        $lead->status = 'converted';
        $lead->save();

        return redirect()->route('leads.index')->with('success', 'Lead converted to customer successfully.');
    }
}
