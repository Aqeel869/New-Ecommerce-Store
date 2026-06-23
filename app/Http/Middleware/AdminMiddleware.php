<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $adminId = Session::get('admin_id');

        if (!$adminId) {
            return redirect('/admin/login');
        }

        $user = \App\Models\User::find($adminId);

        if (!$user || $user->role != 1) {
            return redirect('/admin/login');
        }

        return $next($request);
    }
}