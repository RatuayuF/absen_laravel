<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Fungsi untuk menampilkan form register
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    // Fungsi untuk memproses data registrasi
    public function register(Request $request)
    {
        // Validasi data input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        // Buat user baru
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Redirect ke halaman login setelah registrasi berhasil
        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    // Fungsi untuk menampilkan form login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Fungsi untuk memproses data login
    public function login(Request $request)
    {
        // Validasi data input
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Coba proses autentikasi
        if (Auth::attempt($credentials)) {
            // Regenerasi sesi untuk menghindari serangan session fixation
            $request->session()->regenerate();

            // Redirect ke halaman home setelah login berhasil
            return redirect()->intended('/')->with('success', 'Login berhasil!');
        }

        // Redirect kembali ke form login dengan pesan error jika gagal
        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ]);
    }

    // Fungsi untuk logout
    public function logout(Request $request)
    {
        Auth::logout();

        // Invalidasi sesi dan hapus token CSRF
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect ke halaman utama
        return redirect('/')->with('success', 'Logout berhasil!');
    }
}