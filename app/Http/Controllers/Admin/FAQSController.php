<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Service;
use App\Models\Admin\FAQS;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Hash;

class FAQSController extends Controller
{
    public function Grid()
    {
        $faqs = FAQS::all();
        $totalCount = FAQS::count();
        $activeCount = FAQS::where('status', '1')->count();
        $InactiveCount = FAQS::where('status', '2')->count();
        return view('admin.pages.faqs.grid', compact('faqs', 'totalCount', 'activeCount', 'InactiveCount'));
    }

    public function Add(Request $request)
    {
        $validated = $request->validate([
            'question'          => 'required|string|max:255',
            'answer'            => 'required|string',
            'status'            => 'required|in:0,1',
        ], [
            'question.required'             => 'Please enter Question.',
            'answer.required'             => 'Please enter Answer.',
            'status.required'                   => 'Please select a Status.',
        ]);

        DB::beginTransaction();

        try {
            FAQS::create([
                'question'                 => $validated['question'],
                'answer'                   => $validated['answer'],
                'status'                   => $validated['status'],
                'added_by'                 => Auth::user()->username,
            ]);

            logHistory(Auth::user()->username, $request->ip(), 'FAQ Added ' . $request->question);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'FAQ added successfully.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    public function View(Request $request)
    {
        $faqs = FAQS::findOrFail($request->id);
        return view('admin.pages.faqs.view', compact('faqs'));
    }

    public function Edit(Request $request)
    {
        $faqs = FAQS::findOrFail($request->id);
        return view('admin.pages.faqs.edit', compact('faqs'));
    }

    public function Update(Request $request)
    {
        $id = $request->input('data_id');
        $faq = FAQS::findOrFail($id);

        $validated = $request->validate([
            'faq_question'          => 'required|string|max:255',
            'faq_answer'            => 'required|string',
            'faq_status'            => 'required|in:0,1',
        ], [
            'faq_question.required'             => 'Please enter Question.',
            'faq_answer.required'               => 'Please enter Answer.',
            'faq_status.required'               => 'Please select a Status.',
        ]);

        DB::beginTransaction();

        try {

            $faq->update([
                'question'   => $validated['faq_question'],
                'answer'     => $validated['faq_answer'],
                'status'     => $validated['faq_status'],
                'updated_by' => Auth::user()->username,
            ]);

            logHistory(Auth::user()->username, $request->ip(), 'FAQ Updated ' . $request->question);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'FAQ updated successfully.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    public function Delete(Request $request)
    {
        $id = $request->input('id');

        try {
            $faq = FAQS::findOrFail($id);
            $question = $faq->question;

            $faq->delete();

            logHistory(Auth::user()->username, $request->ip(), 'FAQ Deleted: ' . $question);

            return response()->json([
                'success' => true,
                'message' => 'FAQ Deleted Successfully.'
            ]);
        }  catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Delete failed: ' . $e->getMessage()
            ], 500);
        }
    }
}
