<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::where('is_admin', true)->latest()->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        $currentUser = auth()->user();

        // Kepala can choose kepala, admin or staff; regular admin can only create staff
        if ($currentUser->isKepala()) {
            $allowedRoles = [
                'kepala' => 'Kepala Admin',
                'admin' => 'Admin Biasa',
                'staff' => 'Staff / Operator',
            ];
        } elseif ($currentUser->isAdminBiasa()) {
            $allowedRoles = [
                'staff' => 'Staff / Operator',
            ];
        } else {
            abort(403, 'Akses ditolak.');
        }

        return view('admin.users.create', compact('allowedRoles', 'currentUser'));
    }

    public function store(Request $request): RedirectResponse
    {
        $currentUser = $request->user();

        // Specific validation rules based on who is creating
        if ($currentUser->isAdminBiasa()) {
            $roleRule = ['required', 'in:staff'];
        } elseif ($currentUser->isKepala()) {
            $roleRule = ['required', 'in:kepala,admin,staff'];
        } else {
            abort(403, 'Akses ditolak.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'role' => $roleRule,
            'password' => ['required', 'confirmed', Password::defaults()],
        ], [
            'role.in' => $currentUser->isAdminBiasa()
                ? 'Sebagai Admin biasa, Anda hanya dapat menambahkan akun dengan role Staff.'
                : 'Pilih role yang valid (Kepala Admin, Admin, atau Staff).',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
            'is_admin' => true,
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', "Akun pengguna {$validated['name']} ({$validated['role']}) berhasil ditambahkan!");
    }

    public function edit(User $user): View
    {
        $currentUser = auth()->user();

        // Regular admin can only edit staff users
        if ($currentUser->isAdminBiasa() && $user->role !== 'staff') {
            abort(403, 'Akses ditolak. Admin biasa hanya dapat mengelola akun dengan role Staff.');
        }

        if ($currentUser->isKepala()) {
            $allowedRoles = [
                'admin' => 'Admin Biasa',
                'staff' => 'Staff / Operator',
                'kepala' => 'Kepala Admin',
            ];
        } else {
            $allowedRoles = [
                'staff' => 'Staff / Operator',
            ];
        }

        return view('admin.users.edit', compact('user', 'allowedRoles', 'currentUser'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $currentUser = $request->user();

        // Regular admin can only update staff users
        if ($currentUser->isAdminBiasa() && $user->role !== 'staff') {
            abort(403, 'Akses ditolak. Admin biasa hanya dapat mengelola akun dengan role Staff.');
        }

        $roleRule = $currentUser->isAdminBiasa()
            ? ['required', 'in:staff']
            : ['required', 'in:admin,staff,kepala'];

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'role' => $roleRule,
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];

        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('admin.users.index')
            ->with('success', "Data pengguna {$user->name} berhasil diperbarui!");
    }

    public function destroy(User $user): RedirectResponse
    {
        $currentUser = auth()->user();

        if ($currentUser->id === $user->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        // Regular admin can only delete staff users
        if ($currentUser->isAdminBiasa() && $user->role !== 'staff') {
            abort(403, 'Akses ditolak. Admin biasa hanya dapat menghapus akun dengan role Staff.');
        }

        $userName = $user->name;
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', "Akun {$userName} berhasil dihapus!");
    }
}
