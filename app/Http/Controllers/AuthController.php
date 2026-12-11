<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Menampilkan formulir masuk.
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Memeriksa kredensial serta status persetujuan sebelum membuat sesi masuk.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $email = strtolower(trim($credentials['email']));
        $user = User::where('email', $email)->first();

        if ($user?->isPending()) {
            return back()->withErrors(['email' => 'Akun Anda masih menunggu persetujuan admin.'])->onlyInput('email');
        }

        if ($user && $user->approval_status === 'rejected') {
            return back()->withErrors(['email' => 'Pendaftaran akun Anda ditolak oleh admin.'])->onlyInput('email');
        }

        if (! $user?->isApproved() || ! Auth::attempt(['email' => $email, 'password' => $credentials['password']], $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Email atau kata sandi salah.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    /**
     * Menampilkan formulir pendaftaran peminjam.
     */
    public function showRegister(): View
    {
        return view('auth.register');
    }

    /**
     * Membuat akun baru dengan status menunggu persetujuan admin.
     */
    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users'],
            'nisn' => ['required', 'digits:10', 'unique:users,nisn'],
            'class' => ['required', 'string', 'max:50'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $email = strtolower(trim($data['email']));

        if ($email === 'admin@ruangbaca.test') {
            return back()->withErrors(['email' => 'Email admin tidak bisa didaftarkan dari form pengguna.'])->onlyInput('email');
        }

        $user = User::create([
            'name' => trim($data['name']),
            'email' => $email,
            'nisn' => $data['nisn'],
            'class' => trim($data['class']),
            'password' => $data['password'],
            'role' => 'user',
            'approval_status' => 'pending',
        ]);
        ActivityLog::record('Akun didaftarkan', $user->name.' mendaftar sebagai peminjam.', $user);

        return redirect()->route('login')->with(
            'success',
            'Pendaftaran berhasil dikirim. Akun Anda menunggu persetujuan admin sebelum dapat masuk.'
        );
    }

    /**
     * Mengakhiri sesi pengguna dan memperbarui token keamanan sesi.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
