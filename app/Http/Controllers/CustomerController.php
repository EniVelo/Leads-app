<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    /**
     * Display a listing of customers based on user role
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->hasAnyRole(['admin', 'manager'])) {
            $customers = Customer::with('owner')->latest()->paginate(10);
        } else {
            $customers = $user->customers()->latest()->paginate(10);
        }

        return view('customers.index', compact('customers'));
    }

    /**
     * Show the form for creating a new customer
     */
    public function create()
    {
        $salesUsers = User::all();
        return view('customers.create', compact('salesUsers'));
    }

    /**
     * Store a newly created customer
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'salutation' => 'nullable|string|max:10',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'organization_name' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:255',
            'owner_id' => 'nullable|exists:users,id',
            'notes' => 'nullable|string',
        ]);

        if (!isset($validated['owner_id'])) {
            $validated['owner_id'] = Auth::id();
        }

        Customer::create($validated);

        return redirect()->route('customers.index')
            ->with('success', 'Customer created successfully.');
    }

    /**
     * Display the specified customer
     */
    public function show(Customer $customer)
    {
        $user = Auth::user();

        // Agents can only view their own customers
        if ($user->hasRole('agent') && $customer->owner_id !== $user->id) {
            abort(403, 'Unauthorized action.');
        }

        $customer->load([
            'owner',
            'activities.user',
            'attachments.user',
            'tasks.assignedTo',
            'tasks.createdBy',
        ]);

        return view('customers.show', compact('customer'));
    }

    /**
     * Show the form for editing the customer
     */
    public function edit(Customer $customer)
    {
        $user = Auth::user();

        // Agents can only edit their own customers
        if ($user->hasRole('agent') && $customer->owner_id !== $user->id) {
            abort(403, 'Unauthorized action.');
        }

        $salesUsers = User::all();
        return view('customers.edit', compact('customer', 'salesUsers'));
    }

    /**
     * Update the specified customer
     */
    public function update(Request $request, Customer $customer)
    {
        $user = Auth::user();

        // Agents can only update their own customers
        if ($user->hasRole('agent') && $customer->owner_id !== $user->id) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'first_name'        => 'required|string|max:255',
            'last_name'         => 'required|string|max:255',
            'email'             => 'nullable|email|max:255',
            'phone'             => 'nullable|string|max:20',
            'city'              => 'nullable|string|max:255',
            'state'             => 'nullable|string|max:255',
            'country'           => 'nullable|string|max:255',
            'organization_name' => 'nullable|string|max:255',
            'industry'          => 'nullable|string|max:255',
            'owner_id'          => 'nullable|exists:users,id',
            'notes'             => 'nullable|string',
        ]);

        $customer->update($validated);

        return redirect()->route('customers.index')
            ->with('success', 'Customer updated successfully.');
    }

    /**
     * Remove the specified customer
     */
    public function destroy(Customer $customer)
    {
        $user = Auth::user();

        // Agents can only delete their own customers
        if ($user->hasRole('agent') && $customer->owner_id !== $user->id) {
            abort(403, 'Unauthorized action.');
        }

        $customer->delete();
        return redirect()->back()->with('success', 'Customer deleted successfully.');
    }

    /**
     * Bulk delete customers
     */
    public function bulkDelete(Request $request)
    {
        $user = Auth::user();
        $ids = $request->input('customer_ids', []);

        if (empty($ids)) {
            return redirect()->back()->with('error', 'No customers selected');
        }

        if ($user->hasAnyRole(['admin', 'manager'])) {
            // Admin & Manager can delete all
            Customer::whereIn('id', $ids)->delete();
        } else {
            // Agents can only delete their own
            Customer::whereIn('id', $ids)->where('owner_id', $user->id)->delete();
        }

        return redirect()->back()->with('success', 'Selected customers deleted successfully.');
    }
}
