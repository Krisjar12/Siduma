<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SuperAdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('super-admin.login');
        }

        $admin = Auth::guard('admin')->user();
        
        if (!$admin->isSuperAdmin() || !$admin->isActive()) {
            Auth::guard('admin')->logout();
            return redirect()->route('super-admin.login')->with('error', 'Akses ditolak. Anda bukan Super Admin.');
        }

        return $next($request);
    }
}