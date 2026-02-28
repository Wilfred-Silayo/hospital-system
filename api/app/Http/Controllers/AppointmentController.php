<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    // Create a new appointment
    public function send(Request $request)
    {
        if ($request->user()->role !== 'patient') {
            return response()->json([
                "message" => "Unauthorized",
            ], 403);
        }

        $validated = $request->validate([
            "notes" => "required|string",
            "doctor_id" => "required|exists:users,id",
            "appointment_date" => "required|date",
        ]);

        $validated['user_id'] = $request->user()->id;

        // Check if doctor is available at that date/time
        $exists = Appointment::where('doctor_id', $validated['doctor_id'])
                    ->where('appointment_date', $validated['appointment_date'])
                    ->exists();

        if ($exists) {
            return response()->json([
                "message" => "Doctor is already booked at this time.",
            ], 409);
        }

        $appointment = Appointment::create($validated);

        return response()->json([
            "message" => "Appointment sent successfully",
            "data" => $appointment,
        ], 201);
    }

    // Update an existing appointment
    public function update(Request $request, Appointment $appointment)
    {
        if ($request->user()->id !== $appointment->user_id && $request->user()->role !== 'admin') {
            return response()->json([
                "message" => "Unauthorized",
            ], 403);
        }

        $validated = $request->validate([
            "notes" => "sometimes|string",
            "doctor_id" => "sometimes|exists:users,id",
            "appointment_date" => "sometimes|date",
        ]);

        // If doctor or date is being updated, check availability
        if (isset($validated['doctor_id']) || isset($validated['appointment_date'])) {
            $doctorId = $validated['doctor_id'] ?? $appointment->doctor_id;
            $date = $validated['appointment_date'] ?? $appointment->appointment_date;

            $exists = Appointment::where('doctor_id', $doctorId)
                        ->where('appointment_date', $date)
                        ->where('id', '<>', $appointment->id) // exclude current appointment
                        ->exists();

            if ($exists) {
                return response()->json([
                    "message" => "Doctor is already booked at this time.",
                ], 409);
            }
        }

        $appointment->update($validated);

        return response()->json([
            "message" => "Appointment updated successfully",
            "data" => $appointment,
        ], 200);
    }

    // Show a single appointment
    public function show(Appointment $appointment)
    {
        return response()->json([
            "data" => $appointment,
        ], 200);
    }

    // Delete an appointment
    public function delete(Request $request, Appointment $appointment)
    {
        if ($request->user()->id !== $appointment->user_id && $request->user()->role !== 'admin') {
            return response()->json([
                "message" => "Unauthorized",
            ], 403);
        }

        $appointment->delete();

        return response()->json([
            "message" => "Appointment deleted successfully",
        ], 200);
    }
}