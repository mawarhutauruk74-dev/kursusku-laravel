<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    // MENAMPILKAN HALAMAN LOGIN
    public function showLogin()
    {
        return view('auth.login');
    }

    // PROSES LOGIN USERNAME ATAU EMAIL
    public function login(Request $request)
    {
        $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $login = trim($request->input('login'));
        $password = $request->input('password');

        // Cari akun berdasarkan email atau username
        $user = User::query()
            ->where('email', $login)
            ->orWhere('username', $login)
            ->first();

        // Periksa akun dan password
        if (!$user || !Hash::check($password, $user->password)) {
            return back()
                ->withErrors([
                    'login' => 'Username/email atau password salah.',
                ])
                ->withInput($request->only('login'));
        }

        // Pastikan akun memiliki hak akses
        if (!in_array($user->role, ['admin', 'operator'], true)) {
            return back()
                ->withErrors([
                    'login' => 'Role akun tidak memiliki akses ke dashboard.',
                ])
                ->withInput($request->only('login'));
        }

        // Login menggunakan akun yang ditemukan
        Auth::guard('web')->login(
            $user,
            $request->boolean('remember')
        );

        // Perbarui session
        $request->session()->regenerate();

        return redirect()
            ->route('home')
            ->with('success', 'Login berhasil. Selamat datang di KursusKu!');
    }

    // HALAMAN PROFIL
    public function profile()
    {
        return view('auth.profile');
    }

    // PROSES LOGOUT
    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Anda berhasil logout. Silakan masuk kembali.');
    }

    // HALAMAN LUPA PASSWORD
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    // KIRIM LINK RESET PASSWORD
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', __($status))
            : back()->withErrors([
                'email' => __($status),
            ]);
    }

    // FORM RESET PASSWORD
    public function showResetForm(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->email,
        ]);
    }

    // PROSES RESET PASSWORD
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        $status = Password::reset(
            $request->only(
                'email',
                'password',
                'password_confirmation',
                'token'
            ),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()
                ->route('login')
                ->with('success', __($status))
            : back()->withErrors([
                'email' => __($status),
            ]);
    }
}