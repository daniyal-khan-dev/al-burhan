<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Admin\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AppointmentController extends Controller
{
    public function Book(Request $request)
    {
        $validated = $request->validate([
            'first_name'        => 'required|string|max:50',
            'last_name'         => 'required|string|max:50',
            'phone_no'          => 'required|string|max:20',
            'email_Address'     => 'required|email|max:255',
            'doctor'            => 'nullable|string|max:255',
            'appointment_slot'  => 'nullable|string|max:255',
            'message'           => 'nullable|string|max:2000',
        ], [
            'first_name.required'    => 'Please enter your first name.',
            'last_name.required'     => 'Please enter your last name.',
            'phone_no.required'      => 'Please enter your phone number.',
            'email_Address.required' => 'Please enter your email.',
            'email_Address.email'    => 'Please enter a valid email.',
        ]);

        DB::beginTransaction();
        try {
            Appointment::create([
                'first_name'       => $validated['first_name'],
                'last_name'        => $validated['last_name'],
                'phone_no'         => $validated['phone_no'],
                'email'            => $validated['email_Address'],
                'requested_doctor' => $validated['doctor'] ?? null,
                'requested_slot'   => $validated['appointment_slot'] ?? null,
                'message'          => $validated['message'] ?? null,
                'status'           => 'pending',
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Appointment requested successfully. We will confirm within 30 minutes.',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }
}
