<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\RegistrationResetLink;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    /**
     * Halaman Home (Guest).
     */
    public function home()
    {
        return view('guest.home');
    }

    /**
     * Tampilkan form Login.
     */
    public function showLogin()
    {
        // Halaman login hanya untuk pengguna yang belum login
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('guest.auth.login');
    }

    /**
     * Proses login (Authentication):
     * - validasi email & password
     * - Auth::attempt() memeriksa kredensial ke tabel users
     * - berhasil -> regenerasi session, simpan last_login, ke Dashboard
     * - gagal    -> kembali ke Login dengan pesan error
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Data tambahan ini terpisah dari status autentikasi
            session(['last_login' => now()->format('d M Y H:i')]);

            return redirect()->intended(route('dashboard'))
                ->with('success', 'Login berhasil!');
        }

        return back()
            ->withErrors(['email' => 'Email atau password salah'])
            ->onlyInput('email');
    }

    /**
     * Arahkan pengguna ke halaman login Google.
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->stateless()->redirect();
    }

    /**
     * Tangani callback dari Google:
     * - stateless() menghindari InvalidStateException (state di session tidak cocok)
     * - verify=false hanya untuk lingkungan lokal (masalah sertifikat SSL di localhost)
     * - email dicocokkan dengan tabel users; jika belum ada dibuat sebagai Pelanggan
     */
    public function handleGoogleCallback(Request $request)
    {
        $googleUser = Socialite::driver('google')
            ->setHttpClient(new Client(['verify' => false]))
            ->stateless()
            ->user();

        $user = User::where('email', $googleUser->email)->first();

        if (!$user) {
            $user = User::create([
                'name'     => $googleUser->name ?? $googleUser->email,
                'email'    => $googleUser->email,
                'password' => Str::random(32), // di-hash oleh cast 'hashed'; tidak dipakai untuk login Google
                'role'     => 'Pelanggan',
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        session(['last_login' => now()->format('d M Y H:i')]);

        return redirect()->intended(route('dashboard'))
            ->with('success', 'Login dengan Google berhasil!');
    }

    /**
     * Logout: hapus session, buat token CSRF baru, kembali ke Login.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /**
     * Tampilkan form Register.
     */
    public function showRegister()
    {
        return view('guest.auth.register');
    }

    /**
     * Simpan akun baru lalu arahkan ke halaman Login.
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        // Registrasi publik selalu menjadi Pelanggan (Admin hanya dari Seeder / Data User)
        $data['role'] = 'Pelanggan';

        // password otomatis di-hash oleh cast 'hashed' pada model User
        $user = User::create($data);

        // Kirim email berisi link reset password (gagal kirim tidak membatalkan registrasi)
        try {
            $token = Password::broker()->createToken($user);
            $user->notify(new RegistrationResetLink($token));
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()->route('login')->with('success', 'Registrasi berhasil. Cek email Anda untuk link reset password, atau langsung login.');
    }

    /**
     * Tampilkan form reset password dari link email (berisi token).
     */
    public function showResetForm(Request $request, string $token)
    {
        return view('guest.auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    /**
     * Proses reset password memakai token dari email.
     */
    public function resetWithToken(Request $request)
    {
        $request->validate([
            'token'    => 'required',
            'email'    => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill(['password' => $password])
                    ->setRememberToken(Str::random(60));
                $user->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('success', 'Password berhasil diatur. Silakan login.');
        }

        return back()->withErrors(['email' => 'Link reset tidak valid atau sudah kedaluwarsa.'])->onlyInput('email');
    }

    /**
     * Tampilkan form Lupa Password.
     */
    public function showForgotPassword()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('guest.auth.forgot-password');
    }

    /**
     * Reset password dengan password baru.
     */
    public function resetPassword(Request $request)
    {
        $data = $request->validate([
            'email'    => 'required|email|exists:users,email',
            'password' => 'required|min:8|confirmed',
        ], [
            'email.exists' => 'Email tidak terdaftar.',
        ]);

        $user = User::where('email', $data['email'])->firstOrFail();
        $user->password = $data['password']; // di-hash oleh cast 'hashed'
        $user->setRememberToken(\Illuminate\Support\Str::random(60));
        $user->save();

        return redirect()->route('login')->with('success', 'Password berhasil direset. Silakan login dengan password baru.');
    }
}
