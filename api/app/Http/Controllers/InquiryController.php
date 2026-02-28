<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    // Create a new inquiry
    public function send(Request $request)
    {
        if ($request->user()->role !== 'patient') {
            return response()->json([
                "message" => "Unauthorized",
            ], 403);
        }

        $validated = $request->validate([
            "notes" => "required|string",
        ]);

        $validated['user_id'] = $request->user()->id;

        $inquiry = Inquiry::create($validated);

        return response()->json([
            "message" => "Inquiry sent successfully",
            "data" => $inquiry,
        ], 201);
    }

    // Update an existing inquiry
    public function update(Request $request, Inquiry $inquiry)
    {
        if ($request->user()->id !== $inquiry->user_id && $request->user()->role !== 'admin') {
            return response()->json([
                "message" => "Unauthorized",
            ], 403);
        }

        $validated = $request->validate([
            "notes" => "sometimes|string",
        ]);

        $inquiry->update($validated);

        return response()->json([
            "message" => "Inquiry updated successfully",
            "data" => $inquiry,
        ], 200);
    }

    // Show a single inquiry
    public function show(Inquiry $inquiry)
    {
        return response()->json([
            "data" => $inquiry,
        ], 200);
    }

    // Delete an inquiry
    public function delete(Request $request, Inquiry $inquiry)
    {
        if ($request->user()->id !== $inquiry->user_id && $request->user()->role !== 'admin') {
            return response()->json([
                "message" => "Unauthorized",
            ], 403);
        }

        $inquiry->delete();

        return response()->json([
            "message" => "Inquiry deleted successfully",
        ], 200);
    }
}