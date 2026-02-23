<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerTask;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerTaskController extends Controller
{
    public function store(Request $request, Customer $customer)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority'    => 'required|in:low,medium,high',
            'assigned_to' => 'required|exists:users,id',
            'due_date'    => 'nullable|date',
        ]);

        CustomerTask::create([
            'customer_id' => $customer->id,
            'created_by'  => Auth::id(),
            'assigned_to' => $request->assigned_to,
            'title'       => $request->title,
            'description' => $request->description,
            'priority'    => $request->priority,
            'due_date'    => $request->due_date,
            'status'      => 'pending',
        ]);

        return redirect()->back()->with('success', 'Task created successfully!');
    }

    public function complete(CustomerTask $task)
    {
        $task->update([
            'status'       => 'completed',
            'completed_at' => now(),
        ]);
        return redirect()->back()->with('success', 'Task marked as completed!');
    }

    public function destroy(CustomerTask $task)
    {
        $task->delete();
        return redirect()->back()->with('success', 'Task deleted successfully!');
    }
}
