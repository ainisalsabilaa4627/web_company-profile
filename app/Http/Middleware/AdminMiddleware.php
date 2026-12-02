<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Mengambil ID administrator dari session
        $adminId = $request->session()->get('admin_id');

        // Memeriksa apakah akun masih memiliki hak administrator
        $admin = User::where('id', $adminId)
            ->where('is_admin', true)
            ->exists();

        // Jika belum login atau bukan administrator
        if (!$admin) {
            $request->session()->forget([
                'admin_id',
                'admin_name'
            ]);

            return redirect()
                ->route('admin.login')
                ->with('error', 'Silakan login sebagai administrator terlebih dahulu.');
        }

        // Jika administrator valid, lanjutkan permintaan
        return $next($request);
    }
}
