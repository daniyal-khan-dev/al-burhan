<?php

namespace App\Http\Controllers\User;
use App\Http\Controllers\Controller;
use App\Models\User\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class UserContactController extends Controller
{
        public function Add(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'phone'   => 'required|string|max:15',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ], [
            'name.required' => 'Name is required.',
            'email.required' => 'Email is required.',
            'phone.required' => 'Phone number is required.',
            'subject.required' => 'Subject is required.',
            'message.required' => 'Message is required.',
        ]);

        DB::beginTransaction();

        try {

            // Create contact message
            ContactMessage::create([
                'name'    => $request->name,
                'email'   => $request->email,
                'phone'   => $request->phone,
                'subject' => $request->subject,
                'message' => $request->message,
            ]);

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Message sent successfully.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

}

