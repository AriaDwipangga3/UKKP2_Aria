<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Aturan akses (dicek manual di controller karena levelnya per-baris data,
     * bukan sekadar per-halaman):
     * - admin   : boleh lihat & CRUD semua role (admin, petugas, customer)
     * - petugas : boleh LIHAT data petugas & customer, tapi CRUD (tambah/edit/hapus)
     *             HANYA untuk role customer.
     */

    // Tampilkan daftar user
    public function index()
    {
        $isAdmin = Auth::user()->role === 'admin';

        // Petugas tidak boleh melihat data admin, hanya petugas & customer
        $users = $isAdmin
            ? User::orderBy('role')->get()
            : User::whereIn('role', ['petugas', 'customer'])->orderBy('role')->get();

        return view('admin.users.index', compact('users', 'isAdmin'));
    }

    // Form tambah user
    public function create()
    {
        $isAdmin = Auth::user()->role === 'admin';
        return view('admin.users.create', compact('isAdmin'));
    }

    // Simpan user baru
    public function store(Request $request)
    {
        $isAdmin = Auth::user()->role === 'admin';

        $rules = [
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ];

        // Hanya admin yang boleh memilih role bebas; petugas dipaksa 'customer'
        if ($isAdmin) {
            $rules['role'] = 'required|in:admin,petugas,customer';
        }

        $data = $request->validate($rules);
        $data['role'] = $isAdmin ? $data['role'] : 'customer';

        User::create($data);

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan.');
    }

    // Form edit user
    public function edit(User $user)
    {
        $this->authorizeManage($user);
        $isAdmin = Auth::user()->role === 'admin';
        return view('admin.users.edit', compact('user', 'isAdmin'));
    }

    // Update user
    public function update(Request $request, User $user)
    {
        $this->authorizeManage($user);
        $isAdmin = Auth::user()->role === 'admin';

        $rules = [
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:users,username,' . $user->id,
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6',
        ];

        if ($isAdmin) {
            $rules['role'] = 'required|in:admin,petugas,customer';
        }

        $data = $request->validate($rules);

        // Petugas tidak boleh mengubah role user manapun
        if (!$isAdmin) {
            unset($data['role']);
        }

        // Password hanya diupdate kalau diisi
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'User berhasil diupdate.');
    }

    // Hapus user
    public function destroy(User $user)
    {
        $this->authorizeManage($user);
        $user->delete();
        return redirect()->route('users.index')->with('success', 'User berhasil dihapus.');
    }

    /**
     * Cegah petugas mengelola data selain customer.
     * Admin selalu diizinkan.
     */
    private function authorizeManage(User $user): void
    {
        $current = Auth::user();

        if ($current->role === 'petugas' && $user->role !== 'customer') {
            abort(403, 'Petugas hanya boleh mengelola data customer.');
        }
    }
}
