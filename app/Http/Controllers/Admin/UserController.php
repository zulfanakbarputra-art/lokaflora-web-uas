<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;


class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q', ''));
        $hasRole = Schema::hasColumn('user', 'role');

        $users = User::query()
            ->when($search !== '', function ($query) use ($search, $hasRole) {
                $query->where(function ($q) use ($search, $hasRole) {
                    $q->where('nama', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");

                    if ($hasRole) {
                        $q->orWhere('role', 'like', "%{$search}%");
                    }
                });
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'search', 'hasRole'));
    }

    public function create(): View
    {
        $hasRole = Schema::hasColumn('user', 'role');

        return view('admin.users.create', compact('hasRole'));
    }

    public function store(Request $request): RedirectResponse
    {
        $hasRole = Schema::hasColumn('user', 'role');

        $rules = [
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('user', 'email')],
            'password' => ['required', 'string', 'min:6'],
        ];

        if ($hasRole) {
            $rules['role'] = ['required', Rule::in(['admin', 'user'])];
        }

        $validated = $request->validate($rules);

        $data = [
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ];

        if ($hasRole) {
            $data['role'] = $validated['role'];
        }

        User::create($data);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun baru berhasil dibuat.');
    }

    public function edit(User $user): View
    {
        $hasRole = Schema::hasColumn('user', 'role');

        return view('admin.users.edit', compact('user', 'hasRole'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $hasRole = Schema::hasColumn('user', 'role');

        $rules = [
            'password' => ['nullable', 'string', 'min:6'],
        ];

        if ($hasRole) {
            $rules['role'] = ['required', Rule::in(['admin', 'user'])];
        }

        $validated = $request->validate($rules);

        $data = [];

        if ($hasRole) {
            $isLastAdmin = ($user->role === 'admin')
                && ($validated['role'] !== 'admin')
                && (User::where('role', 'admin')->count() <= 1);

            if ($isLastAdmin) {
                return back()
                    ->withInput()
                    ->with('error', 'Minimal harus ada satu akun admin aktif.');
            }

            $data['role'] = $validated['role'];
        }

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        if (!empty($data)) {
            $user->update($data);
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Hak akses / password user diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ((int) Auth::id() === (int) $user->id) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Akun admin yang sedang aktif tidak bisa dihapus.');
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User berhasil dihapus.');
    }
}
