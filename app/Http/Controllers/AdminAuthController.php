<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    // Menampilkan halaman login
    public function showLoginForm()
    {
        return view('admin.login');
    }

    // Memproses login administrator
    public function login(Request $request)
    {
        // Validasi form login
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Mencari akun yang memiliki hak administrator
        $admin = User::where('email', $validated['email'])
            ->where('is_admin', true)
            ->first();

        // Memeriksa password menggunakan Hash
        if (!$admin || !Hash::check($validated['password'], $admin->password)) {
            return back()
                ->withErrors([
                    'email' => 'Email atau password salah, atau akun bukan administrator.'
                ])
                ->onlyInput('email');
        }

        // Membuat ulang session untuk keamanan
        $request->session()->regenerate();

        // Menyimpan identitas administrator ke session
        $request->session()->put('admin_id', $admin->id);
        $request->session()->put('admin_name', $admin->name);

        // Mengarahkan ke dashboard
        return redirect()->route('admin.dashboard');
    }

    // Logout administrator
    public function logout(Request $request)
    {
        // Menghapus session
        $request->session()->invalidate();

        // Membuat ulang CSRF token
        $request->session()->regenerateToken();

        // Kembali ke halaman login
        return redirect()->route('admin.login')
            ->with('success', 'Anda berhasil logout.');
    }
}
