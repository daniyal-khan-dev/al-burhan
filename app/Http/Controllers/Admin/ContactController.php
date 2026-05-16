<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;


class ContactController extends Controller
{

    public function Grid()
    {
        $contactMessages = ContactMessage::orderByDesc('id')->get();
        $totalCount = ContactMessage::count();
        $unseenCount = ContactMessage::where('status', '0')->count();
        $seenCount = ContactMessage::where('status', '1')->count();
        return view('admin.pages.contact.grid', compact('contactMessages', 'totalCount', 'unseenCount', 'seenCount'));
    }


    public function View(Request $request)
    {
        $contact = ContactMessage::findOrFail($request->id);

        if ($contact->status != '1') {
            $contact->status = '1';
            $contact->save();
            logHistory(Auth::user()->username, $request->ip(), 'Contact Queries Viewed: ' . $contact->name . ' - ' . $contact->subject);
        }

        return view('admin.pages.contact.view', compact('contact'));
    }
}
