<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerAttachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CustomerAttachmentController extends Controller
{
    public function store(Request $request, Customer $customer)
    {
        $request->validate([
            'file'        => 'required|file|max:10240',
            'description' => 'nullable|string|max:255',
        ]);

        $file = $request->file('file');
        $path = $file->store('customer_attachments', 'public');

        CustomerAttachment::create([
            'customer_id' => $customer->id,
            'user_id'     => Auth::id(),
            'file_name'   => $file->getClientOriginalName(),
            'file_path'   => $path,
            'file_type'   => $file->getClientOriginalExtension(),
            'file_size'   => $file->getSize(),
            'description' => $request->description,
        ]);

        return redirect()->back()->with('success', 'File uploaded successfully!');
    }

    public function download($id)
    {
        $attachment = CustomerAttachment::findOrFail($id);
        $filePath   = storage_path('app/public/' . $attachment->file_path);

        if (!file_exists($filePath)) {
            abort(404, 'File not found');
        }

        return response()->download($filePath, $attachment->file_name);
    }

    public function destroy($id)
    {
        $attachment = CustomerAttachment::findOrFail($id);

        if (Storage::disk('public')->exists($attachment->file_path)) {
            Storage::disk('public')->delete($attachment->file_path);
        }

        $attachment->delete();
        return redirect()->back()->with('success', 'File deleted successfully!');
    }
}
