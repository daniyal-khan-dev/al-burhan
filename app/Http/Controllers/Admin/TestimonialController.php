<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class TestimonialController extends Controller
{
    public function Grid()
    {
        $testimonials = Testimonial::orderByDesc('id')->get();
        $totalCount = Testimonial::count();
        $activeCount = Testimonial::where('status', '1')->count();
        $InactiveCount = Testimonial::where('status', '2')->count();

        return view('admin.pages.testinomial.grid', compact('testimonials', 'totalCount', 'activeCount', 'InactiveCount'));
    }

    public function Add(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'feedback_message' => 'required|string',
            'user_image' => 'required|mimes:jpg,jpeg,png',
            'status' => 'required|in:1,2',
        ], [
            'name.required' => 'Please enter Name .',
            'type.required' => 'Please enter Type .',
            'feedback_message.required' => 'Please enter Feedback Message.',
            'status.required' => 'Please select a Status.',
            'user_image.mimes' => 'Only jpg, jpeg, png formats are allowed.',
        ]);

        DB::beginTransaction();

        try {

            $testimonial = Testimonial::create([
                'name' => $validated['name'],
                'type' => $validated['type'],
                'feedback_message' => $validated['feedback_message'],
                'status' => $validated['status'],
                'added_by' => Auth::user()->username,
            ]);

            if ($request->hasFile('user_image')) {
                $image = $request->file('user_image');

                $extension = $image->getClientOriginalExtension();
                $tempName = strtolower(str_replace(' ', '_', $request->name));
                $finalImageName = $tempName.'_'.$testimonial->id.'.'.$extension;
                $destinationPath = public_path('assets/user/img/testimonial');
                $image->move($destinationPath, $finalImageName);
                $testimonial->update(['user_image' => $finalImageName]);
            }

            logHistory(Auth::user()->username, $request->ip(), 'Testimonial Added '.$request->name);
            DB::commit();

            return response()->json(['success' => true, 'message' => 'Testimonial added successfully.']);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['success' => false, 'message' => 'Error: '.$e->getMessage()], 500);
        }
    }

    public function View(Request $request)
    {
        $testimonial = Testimonial::findOrFail($request->id);

        return view('admin.pages.testinomial.view', compact('testimonial'));
    }

    public function Edit(Request $request)
    {
        $testimonial = Testimonial::findOrFail($request->id);

        return view('admin.pages.testinomial.edit', compact('testimonial'));
    }

    public function Update(Request $request)
    {
        $id = $request->input('data_id');
        $testimonial = Testimonial::findOrFail($id);

        $validated = $request->validate([
            'test_name' => 'required|string|max:255',
            'test_type' => 'required|string|max:255',
            'feedbackmessage' => 'required|string',
            'test_status' => 'required|in:1,2',
            'userimage' => 'nullable|mimes:jpg,jpeg,png',

        ]);

        DB::beginTransaction();
        try {

            $testimonial->update([
                'name' => $validated['test_name'],
                'type' => $validated['test_type'],
                'feedback_message' => $validated['feedbackmessage'],
                'status' => $validated['test_status'],
                'updated_by' => Auth::user()->username,
            ]);

            if ($request->hasFile('userimage')) {

                // Delete old image if exists
                if ($testimonial->user_image) {
                    $oldImagePath = public_path('assets/user/img/testimonial/'.$testimonial->user_image);

                    if (File::exists($oldImagePath)) {
                        File::delete($oldImagePath);
                    }
                }

                $image = $request->file('userimage');
                $extension = $image->getClientOriginalExtension();

                $tempName = strtolower(str_replace(' ', '_', $validated['test_name']));
                $finalImageName = $tempName.'_'.$testimonial->id.'.'.$extension;

                $destinationPath = public_path('assets/user/img/testimonial');

                $image->move($destinationPath, $finalImageName);

                $testimonial->update([
                    'user_image' => $finalImageName,
                ]);
            }

            logHistory(Auth::user()->username, $request->ip(), 'Testimonial Updated '.$request->name);

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Testimonial updated successfully.']);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['success' => false, 'message' => 'Error: '.$e->getMessage()], 500);
        }
    }

    public function Delete(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:testimonials,id',
        ], [
            'id.required' => 'Testimonial ID is required.',
            'id.exists' => 'Testimonial not found.',
        ]);

        DB::beginTransaction();

        try {
            $testimonial = Testimonial::findOrFail($request->id);

            // Delete image file if exists
            if ($testimonial->user_image && file_exists(public_path('assets/user/img/testimonial/'.$testimonial->user_image))) {
                unlink(public_path('assets/user/img/testimonial/'.$testimonial->user_image));
            }

            $testimonialName = $testimonial->name;
            $testimonial->delete();

            logHistory(Auth::user()->username, $request->ip(), 'Testimonial Deleted: '.$testimonialName);

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Testimonial deleted successfully.']);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['success' => false, 'message' => 'Error: '.$e->getMessage()], 500);
        }
    }
}
