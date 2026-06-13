<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Menampilkan halaman register
    public function showRegister()
    {
        return view('auth.register');
    }

    // Memproses registrasi akun baru
    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'], // Wajib konfirmasi password
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => 3, // OTOMATIS JADI CUSTOMER/KLIEN
        ]);

        Auth::login($user);

        // KLIEN BARU OTOMATIS DIARAHKAN KE DASHBOARD CUSTOMER
        return redirect('/dashboard')->with('success', 'Akun berhasil didaftarkan! Selamat datang.');
    }

    // Memproses data login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Mengambil nilai checkbox remember (bernilai true jika dicentang)
        $remember = $request->has('remember');

        // Tambahkan variabel $remember ke dalam fungsi attempt bawaan Laravel
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            // AMBIL DATA USER YANG BERHASIL LOGIN
            $user = Auth::user();

            // LOGIKA FILTER REDIRECT BERDASARKAN ROLE_ID
            if ($user->role_id == 1) {
                return redirect()->route('admin.dashboard')->with('success', 'Selamat datang kembali, Admin!');
            } elseif ($user->role_id == 2) {
                return redirect()->route('worker.dashboard')->with('success', 'Selamat bekerja, Tim Worker!');
            } else {
                return redirect('/dashboard')->with('success', 'Selamat datang di Jokikan!');
            }
        }

        return back()->withErrors([
            'email' => 'Email atau password yang kamu masukkan salah.',
        ])->onlyInput('email');
    }

    public function showForgotPassword() 
    {
        return view('auth.forgot-password');
    }

    // Menangani submit form lupa password (Simulasi untuk keperluan UAS)
    public function handleForgotPassword(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        return back()->with('status', 'Link reset password berhasil dikirim! Silakan periksa kotak masuk email kamu.');
    }

    // Fitur Ganti Password (Gunakan di Halaman Pengaturan/Profil)
    public function changePassword(Request $request)
    {
        // 1. Validasi input form
        $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'string', 'min:8', 'confirmed'], // 'confirmed' otomatis mencocokkan dengan input 'password_confirmation'
        ]);

        $user = Auth::user();

        // 2. Cek apakah password saat ini cocok dengan di database
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini yang kamu masukkan salah.']);
        }

        // 3. Update password baru (enkripsi dengan Hash::make)
        $user->update([
            'password' => Hash::make($request->password)
        ]);

        return back()->with('success', 'Kata sandi kamu berhasil diperbarui!');
    }

    // Memproses logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}