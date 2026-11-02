<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function createLogin(): View
    {
        return view('auth.login');
    }

    public function createRegistration(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:24', 'regex:/^[0-9+().\s-]{8,24}$/'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'website' => ['prohibited'],
        ]);

        $phoneHash = User::phoneHash($data['phone']);

        if (User::query()->where('phone_hash', $phoneHash)->exists()) {
            return back()
                ->withErrors(['phone' => 'Nomor ponsel sudah terdaftar.'])
                ->withInput($request->except('password', 'password_confirmation'));
        }

        $user = User::create([
            'name' => $data['name'],
            'email' => mb_strtolower($data['email']),
            'phone' => $data['phone'],
            'password' => $data['password'],
            'role' => 'warga',
        ]);
        $user->forceFill(['phone_hash' => $phoneHash])->save();

        event(new Registered($user));
        Auth::login($user);
        $request->session()->regenerate();

        LogAktivitas::create([
            'user_id' => $user->id,
            'aksi' => 'akun_dibuat',
            'subjek_tipe' => User::class,
            'subjek_id' => $user->id,
            'alamat_ip' => $request->ip(),
        ]);

        return redirect()->route('verification.notice')
            ->with('status', 'Akun berhasil dibuat. Silakan verifikasi email Anda.');
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'identifier' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
            'remember' => ['sometimes', 'boolean'],
            'website' => ['prohibited'],
        ]);

        $identifier = trim($data['identifier']);
        $user = filter_var($identifier, FILTER_VALIDATE_EMAIL)
            ? User::query()->where('email', mb_strtolower($identifier))->first()
            : User::query()->where('phone_hash', User::phoneHash($identifier))->first();

        if ($user === null || ! Hash::check($data['password'], $user->password)) {
            return back()
                ->withErrors(['identifier' => 'Email/nomor ponsel atau kata sandi tidak sesuai.'])
                ->withInput($request->only('identifier'));
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        LogAktivitas::create([
            'user_id' => $user->id,
            'aksi' => 'masuk',
            'subjek_tipe' => User::class,
            'subjek_id' => $user->id,
            'alamat_ip' => $request->ip(),
        ]);

        if (! $user->hasVerifiedEmail()) {
            return redirect()->route('verification.notice');
        }

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user !== null) {
            LogAktivitas::create([
                'user_id' => $user->id,
                'aksi' => 'keluar',
                'subjek_tipe' => User::class,
                'subjek_id' => $user->id,
                'alamat_ip' => $request->ip(),
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('laporan.index');
    }

    public function verificationNotice(): View
    {
        return view('auth.verify-email');
    }

    public function resendVerification(Request $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', 'Tautan verifikasi baru telah dikirim ke email Anda.');
    }
}
