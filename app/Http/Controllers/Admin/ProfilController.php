<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function edit(Request $request): View
    {
        $user = User::findOrFail($request->user()->getAuthIdentifier());

        return view('admin.profil', compact('user'));
    }

    public function update(Request $request): RedirectResponse
    {
        $user = User::findOrFail($request->user()->getAuthIdentifier());

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'telp' => ['nullable', 'string', 'max:30'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $namaFoto = $user->photo ?? $user->foto ?? null;

        if ($request->hasFile('foto')) {
            $tujuan = public_path('image/profil');
            if (!File::exists($tujuan)) {
                File::makeDirectory($tujuan, 0755, true);
            }

            if (!empty($namaFoto) && $namaFoto !== 'default.png' && File::exists($tujuan . '/' . $namaFoto)) {
                File::delete($tujuan . '/' . $namaFoto);
            }

            $file = $request->file('foto');
            $namaFoto = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($tujuan, $namaFoto);
        }

        $dataUpdate = [
            'nama' => $validated['nama'],
            'telp' => $validated['telp'] ?? null,
            'alamat' => $validated['alamat'] ?? null,
        ];

        if ($request->hasFile('foto')) {
            $dataUpdate['photo'] = $namaFoto;
        }

        $user->update($dataUpdate);

        return redirect()
            ->route('admin.profil.edit')
            ->with('success', 'Profil admin berhasil diperbarui.');
    }
}