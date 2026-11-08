<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Inertia\Inertia;
use Inertia\Response;

class KepalaKeluargaRegisterController extends Controller
{
    /**
     * Tampilkan formulir registrasi Kepala Keluarga Cabang.
     */
    public function create(): Response
    {
        $defaultBranches = [
            'Cabang Sukapura (Pusat)',
            'Cabang Tasikmalaya',
            'Cabang Bandung Raya',
            'Cabang Garut',
            'Cabang Ciamis & Banjar',
            'Cabang Jabodetabek',
            'Cabang Luar Jawa / Perantauan',
        ];

        return Inertia::render('Auth/KepalaKeluargaRegister', [
            'defaultBranches' => $defaultBranches,
        ]);
    }

    /**
     * Proses pendaftaran Kepala Keluarga baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'family_branch' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'terms' => ['accepted'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar dalam sistem.',
            'family_branch.required' => 'Cabang keluarga wajib dipilih atau diisi.',
            'phone.required' => 'Nomor kontak WhatsApp/telepon wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'terms.accepted' => 'Anda harus menyetujui Syarat & Ketentuan KWS.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => UserRole::KepalaKeluarga,
            'family_branch' => $validated['family_branch'],
            'phone' => $validated['phone'],
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('dashboard')->with('status', 'Selamat datang! Akun Kepala Keluarga Cabang Anda telah berhasil didaftarkan.');
    }
}
