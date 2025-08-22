<?php

namespace App\Http\Controllers;

use App\Models\Kost;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    // Metode untuk memproses login
    public function cek(Request $request)
    {
        // Validasi data input
        $validated = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // Cek kredensial pengguna
        if (Auth::attempt(['email' => $validated['email'], 'password' => $validated['password']])) {
            // Autentikasi berhasil, redirect ke halaman home atau halaman lain
            return view('info-kos', ["nama" => "Antonius Bagas", "title" => "Info Kos", 'kosts' => Kost::all()]);
        } else {
            // Autentikasi gagal
            return back()->with('loginError', 'Username atau password salah.');
        }
    }

    // Metode untuk logout
    public function logout(Request $request)
    {
        // Logout pengguna saat ini
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
