<?php

namespace App\Http\Controllers\Admin;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    // Menampilkan daftar administrator
    public function index(Request $request)
    {
        $search = $request->search;

        $users = User::where('is_admin', true)
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'search'));
    }

    // Menampilkan form tambah administrator
    public function create()
    {
        return view('admin.users.create');
    }

    // Menyimpan administrator baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'is_admin' => true,
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Administrator berhasil ditambahkan.');
    }

    // Menampilkan form edit administrator
    public function edit(User $user)
    {
        abort_unless($user->is_admin, 404);

        return view('admin.users.edit', compact('user'));
    }

    // Memperbarui data administrator
    public function update(Request $request, User $user)
    {
        abort_unless($user->is_admin, 404);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        // Perbarui nama pada session jika akun sendiri yang diedit
        if (session('admin_id') == $user->id) {
            session(['admin_name' => $user->name]);
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Data administrator berhasil diperbarui.');
    }

    // Menghapus administrator
    public function destroy(User $user)
    {
        abort_unless($user->is_admin, 404);

        if (session('admin_id') == $user->id) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Kamu tidak bisa menghapus akun yang sedang digunakan.');
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Administrator berhasil dihapus.');
    }

    // Export data administrator ke PDF
    public function exportPdf()
    {
        $users = User::where('is_admin', true)
            ->orderBy('name')
            ->get();

        $pdf = Pdf::loadView('admin.users.pdf', [
            'users' => $users,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-data-administrator.pdf');
    }
}