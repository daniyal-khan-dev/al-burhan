<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\AppointmentScheduledMail;
use App\Models\Admin\Appointment;
use App\Models\Admin\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AppointmentController extends Controller
{
    public function Grid()
    {
        $appointments = Appointment::with('assignedDoctor')->orderByDesc('id')->get();
        $totalCount = Appointment::count();
        $pendingCount = Appointment::where('status', 'pending')->count();
        $confirmedCount = Appointment::where('status', 'confirmed')->count();

        return view('admin.pages.appointments.grid', compact('appointments', 'totalCount', 'pendingCount', 'confirmedCount'));
    }

    public function View(Request $request)
    {
        $appointment = Appointment::with('assignedDoctor')->findOrFail($request->id);
        return view('admin.pages.appointments.view', compact('appointment'));
    }

    public function Edit(Request $request)
    {
        $appointment = Appointment::with('assignedDoctor')->findOrFail($request->id);
        $doctors = Doctor::where('status', '1')->orderBy('name')->get();
        return view('admin.pages.appointments.edit', compact('appointment', 'doctors'));
    }

    public function Update(Request $request)
    {
        $appointment = Appointment::findOrFail($request->id);

        $validated = $request->validate([
            'assigned_doctor_id' => 'required|exists:doctors,id',
            'scheduled_at'       => 'required|date',
            'appt_status'        => 'required|in:pending,confirmed,cancelled',
            'admin_notes'        => 'nullable|string|max:2000',
        ]);

        DB::beginTransaction();
        try {
            $appointment->update([
                'assigned_doctor_id' => $validated['assigned_doctor_id'],
                'scheduled_at'       => $validated['scheduled_at'],
                'status'             => $validated['appt_status'],
                'admin_notes'        => $validated['admin_notes'] ?? null,
                'updated_by'         => Auth::user()->username,
            ]);

            $doctor = Doctor::find($validated['assigned_doctor_id']);
            $scheduled = Carbon::parse($validated['scheduled_at'])->format('d M Y, h:i A');

            try {
                Mail::to($appointment->email)->send(
                    new AppointmentScheduledMail($appointment, $doctor?->name, $scheduled)
                );
            } catch (\Throwable $e) {
                Log::warning('Appointment email failed: ' . $e->getMessage());
            }

            logHistory(Auth::user()->username, $request->ip(), 'Appointment Updated for ' . $appointment->first_name . ' ' . $appointment->last_name);
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Appointment updated and notification sent to ' . $appointment->email,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    public function Delete(Request $request)
    {
        $request->validate(['id' => 'required|exists:appointments,id']);

        DB::beginTransaction();
        try {
            $appointment = Appointment::findOrFail($request->id);
            $name = $appointment->first_name . ' ' . $appointment->last_name;
            $appointment->delete();

            logHistory(Auth::user()->username, $request->ip(), 'Appointment Deleted for ' . $name);
            DB::commit();

            return response()->json(['success' => true, 'message' => 'Appointment deleted successfully.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }
}
