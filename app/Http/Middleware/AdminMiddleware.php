<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('admin.login');
        }
        
        $admin = Auth::guard('admin')->user();
       
        if (!$admin->isActive()) {
            Auth::guard('admin')->logout();
            return redirect()->route('admin.login')->with('error', 'Akun Anda telah dinonaktifkan.');
        }
        
        // HAPUS BAGIAN INI - biar superadmin bisa akses admin dashboard
        // if ($admin->isSuperAdmin()) {
        //     return redirect()->route('super-admin.dashboard');
        // }
        
        return $next($request);
    }
}