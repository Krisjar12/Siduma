<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AdminLoginController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest:admin')->except('logout');
    }

    public function showLoginForm()
    {
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('username', 'password');

        if (Auth::guard('admin')->attempt($credentials, $request->boolean('remember'))) {
            $admin = Auth::guard('admin')->user();
            
            // Cek status akun sebelum melanjutkan
            if (!$admin->isActive()) {
                Auth::guard('admin')->logout();
                
                return back()->with('error', 'Akun Anda belum diaktifkan oleh Super Administrator. Silakan hubungi Super Administrator untuk mengaktifkan akun Anda atau tunggu hingga akun Anda disetujui.')
                    ->withInput($request->only('username'));
            }

            $request->session()->regenerate();

            // Redirect berdasarkan role
            if ($admin->isSuperAdmin()) {
                return redirect()->intended(route('super-admin.dashboard'))
                    ->with('success', 'Selamat datang kembali, ' . $admin->name . '!');
            } else {
                return redirect()->intended(route('admin.dashboard'))
                    ->with('success', 'Selamat datang kembali, ' . $admin->name . '!');
            }
        }

        throw ValidationException::withMessages([
            'username' => ['Kombinasi username dan password yang Anda masukkan tidak valid. Silakan periksa kembali dan coba lagi.'],
        ]);
    }

    public function logout(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        $adminName = $admin ? $admin->name : '';
        
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('success', 'Anda telah berhasil logout' . ($adminName ? ', ' . $adminName : '') . '. Terima kasih!');
    }
}