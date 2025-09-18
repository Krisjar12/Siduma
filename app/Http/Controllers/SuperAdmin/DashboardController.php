<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_admins' => Admin::where('role', 'admin')->count(),
            'active_admins' => Admin::where('role', 'admin')->where('status', 'active')->count(),
            'inactive_admins' => Admin::where('role', 'admin')->where('status', 'inactive')->count(),
            'total_super_admins' => Admin::where('role', 'super_admin')->count(),
        ];

        return view('super-admin.dashboard.index', compact('stats'));
    }
}