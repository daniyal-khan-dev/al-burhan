<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin\Admin;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function loginView(Request $request)
    {
        if (Auth::check()) {
            if (Auth::user()) {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('home');
        }

        $response = response()->view('auth.login');

        return $response->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')->header('Pragma', 'no-cache')->header('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');
    }


    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login_username' => 'required',
            'login_password' => 'required|min:7',
        ], [
            'login_username.required' => 'Username is required.',
            'login_password.required' => 'Password is required.',
            'login_password.min' => 'Password must be at least 7 characters.',
        ]);

        // Find user by username
        $admin = Admin::where('username', $credentials['login_username'])->first();

        if (!$admin) {
            return $request->ajax()
                ? response()->json(['errors' => ['login_username' => ['Username does not exist.']]], 422)
                : back()->withErrors(['login_username' => 'Username does not exist.'])->withInput();
        }

        // Check password
        if (!Hash::check($credentials['login_password'], $admin->password)) {
            return $request->ajax()
                ? response()->json(['errors' => ['login_password' => ['Incorrect password.']]], 422)
                : back()->withErrors(['login_password' => 'Incorrect password.'])->withInput();
        }

        // Log the user in manually
        Auth::login($admin, $request->filled('remember'));
        $request->session()->regenerate();

        logHistory(Auth::user()->username, $request->ip(), 'Logged In ' . Auth::user()->username);

        if ($request->ajax()) {
            return response()->json([
                'message' => 'Login successful!',
                'redirect' => route('admin.dashboard'), // Set your default route here
            ]);
        }
    }

    public function logout(Request $request)
    {
        $user_name = Auth::user()->username;
        $user = Auth::user();

        if ($user) {
            $user->setRememberToken(null); // remove token from DB
            $user->save();
        }
        Auth::logout();
        logHistory($user_name, $request->ip(), 'Logged Out ' . $user_name);
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('success', 'You have been logged out successfully.');
    }
}
