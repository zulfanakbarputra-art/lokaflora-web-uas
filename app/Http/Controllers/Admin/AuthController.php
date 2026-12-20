<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    private function generateCaptcha(Request $request): string
    {
        $code = strtoupper(Str::random(5));
        $request->session()->put('captcha_code', $code);

        return $code;
    }

    public function showLogin(Request $request): View
    {
        $captcha = $this->generateCaptcha($request);

        return view('auth.login', compact('captcha'));
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'captcha' => ['required', 'string'],
        ]);

        $expectedCaptcha = $request->session()->pull('captcha_code');

        if (! $expectedCaptcha || strtoupper(trim($validated['captcha'])) !== $expectedCaptcha) {
            return back()
                ->withInput($request->except('password', 'captcha'))
                ->withErrors(['captcha' => 'Kode captcha tidak sesuai.']);
        }

        if (Auth::attempt(['email' => $validated['email'], 'password' => $validated['password']])) {
            $request->session()->regenerate();

            $user = Auth::user();
            if ($user && $user->role === 'admin') {
                return redirect()->intended('/admin/dashboard');
            }

            return redirect()->intended('/');
        }

        return back()
            ->withInput($request->except('password', 'captcha'))
            ->withErrors(['email' => 'Email atau password salah.']);
    }

    public function showRegister(Request $request): View
    {
        $captcha = $this->generateCaptcha($request);

        return view('auth.register', compact('captcha'));
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:user,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'telp' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string'],
            'captcha' => ['required', 'string'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $expectedCaptcha = $request->session()->pull('captcha_code');

        if (! $expectedCaptcha || strtoupper(trim($validated['captcha'])) !== $expectedCaptcha) {
            return back()
                ->withInput($request->except('password', 'password_confirmation', 'captcha'))
                ->withErrors(['captcha' => 'Kode captcha tidak sesuai.']);
        }

        $photoName = 'default.png';

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $photoName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('image/profil'), $photoName);
        }

        $user = User::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'telp' => $validated['telp'],
            'alamat' => $validated['alamat'],
            'photo' => $photoName,
            'role' => 'user',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}