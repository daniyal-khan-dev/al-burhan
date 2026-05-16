<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Admin;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function Grid()
    {
        $adminUsers = Admin::orderByDesc('id')->get();
        $totalCount = Admin::count();
        $activeCount = Admin::where('status', 1)->count();
        $inActiveCount = Admin::where('status', 2)->count();

        return view('admin.pages.user.grid', compact('adminUsers', 'totalCount', 'activeCount', 'inActiveCount'));
    }

    public function Add(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'status' => 'required',
            'username' => 'required|unique:admins,username',
            'password' => 'required|min:7',
        ], [
            'first_name.required' => 'Please enter first name.',
            'last_name.required' => 'Please enter last name.',
            'status.required' => 'Please Select a status.',
            'username.unique' => 'This username is already taken.',
        ]);

        DB::beginTransaction();

        try {
            Admin::create([
                'first_name'      => $request->first_name,
                'last_name'       => $request->last_name,
                'username'        => $validated['username'],
                'password'        => Hash::make($validated['password']),
                'email'           => $request->email,
                'status'          => $request->status,
                'added_by'        => Auth::user()->username,
            ]);

            logHistory(Auth::user()->username, $request->ip(), 'Admin Added ' . $request->username);
            DB::commit();

            return response()->json(['success' => true, 'message' => 'Admin added successfully.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    public function View(Request $request)
    {
        $user = Admin::findOrFail($request->id);
        return view('admin.pages.user.view', compact('user'));
    }

    public function Edit(Request $request)
    {
        $user = Admin::findOrFail($request->id);
        return view('admin.pages.user.edit', compact('user'));
    }
    
    public function Update(Request $request)
    {
        $user = Admin::findOrFail($request->id);

        $validated = $request->validate([
            'first_name' => 'required|string|max:50',
            'last_name'  => 'required|string|max:50',
            'user_name'  => 'required|string|max:50|unique:admins,username,' . $user->id,
            'email'      => 'nullable|email|max:255',
            'status'     => 'required|in:1,2',
            'password'   => 'nullable|min:7',
        ], [
            'first_name.required' => 'Please enter first name.',
            'last_name.required'  => 'Please enter last name.',
            'user_name.required'  => 'Please enter Username.',
            'user_name.unique'    => 'This username is already taken.',
            'status.required'     => 'Please select a status.',
            'password.min'        => 'Password must be at least 7 characters.',
        ]);

        DB::beginTransaction();
        try {
            $updateData = [
                'first_name' => $validated['first_name'],
                'last_name'  => $validated['last_name'],
                'username'   => $validated['user_name'],
                'email'      => $validated['email'] ?? $user->email,
                'status'     => $validated['status'],
                'updated_by' => Auth::user()->username,
            ];

            if (!empty($request->password)) {
                $updateData['password'] = Hash::make($request->password);
            }

            $user->update($updateData);

            logHistory(Auth::user()->username, $request->ip(), 'Admin Updated ' . $validated['user_name']);
            DB::commit();

            return response()->json(['success' => true, 'message' => 'Admin updated successfully.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }
    
    public function Delete(Request $request)
    {
        $user = Admin::findOrFail($request->id);
    
        DB::beginTransaction();
        try {
            $user->delete();
    
            logHistory(Auth::user()->username, $request->ip(), 'Admin Deleted ' . $user->username);
            DB::commit();
    
            return response()->json(['success' => true, 'message' => 'Admin deleted successfully.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }
}
