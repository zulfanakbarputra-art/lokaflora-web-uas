<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function edit(): View
    {
        /** @var User $user */
        $user = Auth::user();

        return view('profil-user', compact('user'));
    }

    public function update(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'telp' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $photoName = $user->photo ?: 'default.png';

        if ($request->hasFile('photo')) {
            if ($photoName && $photoName !== 'default.png') {
                $oldPath = public_path('image/profil/' . $photoName);
                if (file_exists($oldPath)) {
                    @unlink($oldPath);
                }
            }

            $file = $request->file('photo');
            $photoName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('image/profil'), $photoName);
        }

        $user->update([
            'nama' => $validated['nama'],
            'telp' => $validated['telp'],
            'alamat' => $validated['alamat'],
            'photo' => $photoName,
        ]);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}