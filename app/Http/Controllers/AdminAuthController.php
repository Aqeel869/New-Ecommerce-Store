<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Session;

class AdminAuthController extends Controller
{
    public function loginForm()
    {
        
        if (Session::has('admin_id')) {
            $user = User::find(Session::get('admin_id'));
            if ($user && $user->role == 1) {
                return redirect('/admin/dashboard');
            }
            
            Session::forget('admin_id');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        
        if (Session::has('admin_id')) {
            $user = User::find(Session::get('admin_id'));
            if ($user && $user->role == 1) {
                return redirect('/admin/dashboard');
            }
            Session::forget('admin_id');
        }

        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->with('error', 'Invalid email');
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Invalid password');
        }

        if ($user->role != 1) {
            return back()->with('error', 'Not admin');
        }

        Session::put('admin_id', $user->id);

        return redirect('/admin/dashboard');
    }

    public function logout()
    {
        Session::forget('admin_id');
        return redirect('/admin/login');
    }
}