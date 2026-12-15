<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Validator;

/**
 * Pemilik: Natasya (Akun & Data Master)
 *
 * showLogin/login/logout sudah jalan sebagai CONTOH POLA (validasi -> error -> proses -> redirect).
 * Tugas Natasya: registrasi (showRegister/register) dan penyempurnaan alur akun.
 */
final class AuthController extends Controller
{
    public function showLogin(Request $request): void
    {
        $this->view('auth/login', ['title' => 'Masuk'], 'layouts/auth');
    }

    public function login(Request $request): void
    {
        $login = trim((string) $request->input('login', ''));

        $validator = Validator::make(
            $request->all(),
            ['login' => 'required|max:100', 'password' => 'required'],
            ['login' => 'Email atau NIM', 'password' => 'Kata sandi']
        );

        if ($validator->fails()) {
            $this->kembaliDenganError($validator->errors(), ['login' => $login], '/login');
        }

        if (!Auth::attempt($login, (string) $request->input('password'))) {
            $this->kembaliDenganError(['login' => ['Email/NIM atau kata sandi salah.']], ['login' => $login], '/login');
        }

        redirect(Auth::homePath());
    }

    public function showRegister(Request $request): void
    {
        // TODO(Natasya): form registrasi (nama, NIM, program studi, no. telepon, email, kata sandi)
        $this->view('auth/register', ['title' => 'Registrasi'], 'layouts/auth');
    }

    public function register(Request $request): void
    {
        // TODO(Natasya): validasi, cek NIM/email belum terdaftar (Pengguna::emailAtauNimTerdaftar),
        // password_hash(), simpan dengan peran 'mahasiswa', redirect ke /login.
        $this->belumTersedia();
    }

    public function logout(Request $request): void
    {
        Auth::logout();
        redirect('/login');
    }
}
