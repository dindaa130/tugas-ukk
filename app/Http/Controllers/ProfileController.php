<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Menampilkan identitas pengguna yang sedang masuk.
     */
    public function profile(Request $request): View
    {
        return view('profile.index', ['user' => $request->user()]);
    }

    /**
     * Memvalidasi lalu menyimpan perubahan nama, NISN, dan kelas pengguna.
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nisn' => ['required', 'digits:10', Rule::unique('users', 'nisn')->ignore($request->user()->id)],
            'class' => ['required', 'string', 'max:50'],
        ]);

        $request->user()->update([
            'name' => trim($data['name']),
            'nisn' => $data['nisn'],
            'class' => trim($data['class']),
        ]);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Menampilkan halaman pengaturan kata sandi.
     */
    public function settings(Request $request): View
    {
        return view('profile.settings', ['user' => $request->user()]);
    }

    /**
     * Memastikan kata sandi lama benar sebelum menyimpan kata sandi baru.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $request->user()->update(['password' => Hash::make($data['password'])]);

        return back()->with('success', 'Kata sandi berhasil diperbarui.');
    }
}
