<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerActivityController extends Controller
{
    public function store(Request $request, Customer $customer)
    {
        $request->validate([
            'type'          => 'required|in:note,call,email,meeting,sms,other',
            'subject'       => 'nullable|string|max:255',
            'description'   => 'required|string',
            'activity_date' => 'nullable|date',
        ]);

        CustomerActivity::create([
            'customer_id'   => $customer->id,
            'user_id'       => Auth::id(),
            'type'          => $request->type,
            'subject'       => $request->subject,
            'description'   => $request->description,
            'activity_date' => $request->activity_date ?? now(),
        ]);

        return redirect()->back()->with('success', 'Activity added successfully!');
    }

    public function destroy(CustomerActivity $activity)
    {
        $activity->delete();
        return redirect()->back()->with('success', 'Activity deleted successfully!');
    }
}
