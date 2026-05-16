<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class DoctorController extends Controller
{
    public function Grid()
    {
        $doctors = Doctor::orderByDesc('id')->get();
        $totalCount = Doctor::count();
        $activeCount = Doctor::where('status', '1')->count();
        $InactiveCount = Doctor::where('status', '2')->count();

        return view('admin.pages.doctors.grid', compact('doctors', 'totalCount', 'activeCount', 'InactiveCount'));
    }

    public function Add(Request $request)
    {
        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'specialization'  => 'required|string|max:255',
            'rating'          => 'required|numeric|min:0|max:5',
            'image'           => 'required|mimes:jpg,jpeg,png|max:4096',
            'status'          => 'required|in:1,2',
            'schedule'        => 'nullable|string',
        ], [
            'image.required'  => 'Please upload a doctor photo.',
            'image.mimes'     => 'Photo must be a jpg, jpeg or png file.',
            'image.max'       => 'Photo must be no larger than 4MB.',
        ]);

        $scheduleJson = null;
        if ($request->filled('schedule')) {
            $decoded = json_decode($request->input('schedule'), true);
            $scheduleJson = (is_array($decoded) && !empty($decoded)) ? $request->input('schedule') : null;
        }

        DB::beginTransaction();
        try {
            $doctor = Doctor::create([
                'name'           => $validated['name'],
                'specialization' => $validated['specialization'],
                'rating'         => $validated['rating'],
                'schedule'       => $scheduleJson,
                'status'         => $validated['status'],
                'added_by'       => Auth::user()->username,
            ]);

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $extension = $image->getClientOriginalExtension();
                $tempName = strtolower(str_replace(' ', '_', $request->name));
                $finalImageName = $tempName . '_' . $doctor->id . '.' . $extension;
                $destinationPath = public_path('assets/user/img/doctors');
                if (!File::exists($destinationPath)) {
                    File::makeDirectory($destinationPath, 0755, true);
                }
                $image->move($destinationPath, $finalImageName);
                $doctor->update(['image' => $finalImageName]);
            }

            logHistory(Auth::user()->username, $request->ip(), 'Doctor Added ' . $request->name);
            DB::commit();

            return response()->json(['success' => true, 'message' => 'Doctor added successfully.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    public function View(Request $request)
    {
        $doctor = Doctor::findOrFail($request->id);
        return view('admin.pages.doctors.view', compact('doctor'));
    }

    public function Edit(Request $request)
    {
        $doctor = Doctor::findOrFail($request->id);
        return view('admin.pages.doctors.edit', compact('doctor'));
    }

    public function Update(Request $request)
    {
        $doctor = Doctor::findOrFail($request->id);

        $validated = $request->validate([
            'doc_name'           => 'required|string|max:255',
            'doc_specialization' => 'required|string|max:255',
            'doc_rating'         => 'required|numeric|min:0|max:5',
            'doc_status'         => 'required|in:1,2',
            'doc_image'          => 'nullable|mimes:jpg,jpeg,png|max:4096',
            'schedule'           => 'nullable|string',
        ]);

        $scheduleJson = null;
        if ($request->filled('schedule')) {
            $decoded = json_decode($request->input('schedule'), true);
            $scheduleJson = (is_array($decoded) && !empty($decoded)) ? $request->input('schedule') : null;
        }

        DB::beginTransaction();
        try {
            $doctor->update([
                'name'           => $validated['doc_name'],
                'specialization' => $validated['doc_specialization'],
                'rating'         => $validated['doc_rating'],
                'schedule'       => $scheduleJson,
                'status'         => $validated['doc_status'],
                'updated_by'     => Auth::user()->username,
            ]);

            if ($request->hasFile('doc_image')) {
                if ($doctor->image) {
                    $oldImagePath = public_path('assets/user/img/doctors/' . $doctor->image);
                    if (File::exists($oldImagePath)) {
                        File::delete($oldImagePath);
                    }
                }

                $image = $request->file('doc_image');
                $extension = $image->getClientOriginalExtension();
                $tempName = strtolower(str_replace(' ', '_', $validated['doc_name']));
                $finalImageName = $tempName . '_' . $doctor->id . '.' . $extension;
                $destinationPath = public_path('assets/user/img/doctors');
                if (!File::exists($destinationPath)) {
                    File::makeDirectory($destinationPath, 0755, true);
                }
                $image->move($destinationPath, $finalImageName);
                $doctor->update(['image' => $finalImageName]);
            }

            logHistory(Auth::user()->username, $request->ip(), 'Doctor Updated ' . $request->doc_name);
            DB::commit();

            return response()->json(['success' => true, 'message' => 'Doctor updated successfully.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    public function Delete(Request $request)
    {
        $request->validate(['id' => 'required|exists:doctors,id']);

        DB::beginTransaction();
        try {
            $doctor = Doctor::findOrFail($request->id);

            if ($doctor->image) {
                $oldImagePath = public_path('assets/user/img/doctors/' . $doctor->image);
                if (File::exists($oldImagePath)) {
                    File::delete($oldImagePath);
                }
            }

            $name = $doctor->name;
            $doctor->delete();

            logHistory(Auth::user()->username, $request->ip(), 'Doctor Deleted ' . $name);
            DB::commit();

            return response()->json(['success' => true, 'message' => 'Doctor deleted successfully.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }
}
