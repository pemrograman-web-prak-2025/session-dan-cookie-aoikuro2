<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Session;



class AuthController extends Controller
{
    // Show login form
    public function createLogin()
    {
        return view('auth.login');
    }

    // Handle login submit
   public function storeLogin(Request $request)
{
    $request->validate([
        'name' => 'required|string',
        'password' => 'required|string',
    ]);

    $name = $request->input('name');
    $password = $request->input('password');

    // Cari user berdasarkan kolom NAME (case-insensitive)
    $user = User::whereRaw('lower(NAME) = ?', [strtolower($name)])->first();

    if (! $user) {
        return back()->withErrors(['name' => 'User not found'])->withInput();
    }

    $stored = $user->PASSWORD;
    $passwordMatches = false;

    // Cek hash / plain text
    if (str_starts_with($stored, '$2y$') || str_starts_with($stored, '$2a$')) {
        $passwordMatches = Hash::check($password, $stored);
    } else {
        $passwordMatches = $password === $stored;
    }

    if (! $passwordMatches) {
        return back()->withErrors(['password' => 'Invalid credentials'])->withInput();
    }

    // Login berhasil
    Auth::login($user);

    // ====== Tambahan Remember Me ======
    if ($request->has('remember')) {
        // Simpan cookie selama 7 hari
        Cookie::queue('remember_name', $name, 60 * 24 * 7);
    } else {
        // Hapus cookie jika tidak di-check
        Cookie::queue(Cookie::forget('remember_name'));
    }

    // Simpan nama user di session
    Session::put('username', $name);
    // ===============================

    return redirect()->intended(route('dashboard.index'));
}

    // Show register form
    public function createRegister()
    {
        return view('auth.register');
    }

    // Handle register submit
    public function storeRegister(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:user,NAME',
            'password' => 'required|string|min:4|confirmed',
        ]);

        // create user (we store hashed password)
        $user = User::create([
            'NAME' => $request->input('name'),
            'PASSWORD' => bcrypt($request->input('password')),
        ]);

        Auth::login($user);

        return redirect()->route('dashboard.index');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
