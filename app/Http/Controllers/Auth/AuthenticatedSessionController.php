<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Laravel\Socialite\Socialite;
use Throwable;

class AuthenticatedSessionController extends Controller
{
    /**
     * Tampilkan halaman masuk.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Autentikasi pengguna berdasarkan kredensial yang diberikan.
     *
     * Pengguna yang belum verifikasi email tidak bisa masuk —
     * diarahkan ke halaman aktivasi email.
     */
    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if (! Auth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => 'Email atau kata sandi yang Anda masukkan salah.',
            ]);
        }

        $user = Auth::user();

        if (! $user->hasVerifiedEmail()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            $request->session()->put('pending_verification_email', $user->email);

            return redirect()->route('verification.notice');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }

    /**
     * Akhiri sesi pengguna lalu kembali ke beranda.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    /**
     * Alihkan pengguna ke halaman masuk Google.
     */
    public function redirectToGoogle(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Terima callback OAuth Google lalu autentikasi penggunanya.
     */
    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable $e) {
            report($e);

            return redirect()->route('login')->withErrors([
                'email' => 'Gagal masuk dengan Google. Silakan coba lagi.',
            ]);
        }

        if ($googleUser->getEmail() === null) {
            return redirect()->route('login')->withErrors([
                'email' => 'Akun Google Anda tidak memiliki email yang valid.',
            ]);
        }

        $user = User::where('google_id', $googleUser->getId())->first()
            ?? User::withTrashed()->where('email', $googleUser->getEmail())->first();

        if ($user?->trashed()) {
            return redirect()->route('login')->withErrors([
                'email' => 'Akun dengan email ini telah dinonaktifkan.',
            ]);
        }

        $user ??= User::create([
            'name' => $googleUser->getName() ?: 'Pengguna',
            'email' => $googleUser->getEmail(),
            'google_id' => $googleUser->getId(),
            'nim_nip' => User::nimNipFromEmail($googleUser->getEmail()),
            'password' => Str::random(32),
        ]);

        if ($user->google_id !== $googleUser->getId()) {
            $user->update(['google_id' => $googleUser->getId()]);
        }

        if (! $user->hasVerifiedEmail() && strcasecmp($user->email, $googleUser->getEmail()) === 0) {
            $user->markEmailAsVerified();
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }
}
