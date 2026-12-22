<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Validator;
use App\Models\Pengguna;
use PDOException;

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
        $loginInput = $request->input('login', '');
        $login = is_string($loginInput) ? trim($loginInput) : '';

        $validator = Validator::make(
            $request->all(),
            ['login' => 'required|max:100', 'password' => 'required'],
            ['login' => 'Email atau NIM', 'password' => 'Kata sandi']
        );

        if ($validator->fails()) {
            $this->kembaliDenganError($validator->errors(), ['login' => $login], '/login');
        }

        $passwordInput = $request->input('password');

        if (!Auth::attempt($login, is_string($passwordInput) ? $passwordInput : '')) {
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
        $inputTeks = static function (string $kolom) use ($request): string {
            $nilai = $request->input($kolom);

            return is_string($nilai) ? $nilai : '';
        };

        $data = [
            'nama' => trim($inputTeks('nama')),
            'nomor_induk' => trim($inputTeks('nomor_induk')),
            'unit_prodi' => trim($inputTeks('unit_prodi')),
            'no_telepon' => trim($inputTeks('no_telepon')),
            'email' => strtolower(trim($inputTeks('email'))),
        ];
        $password = $inputTeks('password');
        $konfirmasi = $inputTeks('password_confirmation');

        $validator = Validator::make(
            $data + ['password' => $password, 'password_confirmation' => $konfirmasi],
            [
                'nama' => 'required|max:100',
                'nomor_induk' => 'required|max:30',
                'unit_prodi' => 'required|max:100',
                'no_telepon' => 'required|max:20',
                'email' => 'required|email|max:100',
                'password' => 'required|min:8|max:72',
                'password_confirmation' => 'required',
            ],
            [
                'nama' => 'Nama lengkap',
                'nomor_induk' => 'NIM',
                'unit_prodi' => 'Program studi',
                'no_telepon' => 'Nomor telepon',
                'email' => 'Email',
                'password' => 'Kata sandi',
                'password_confirmation' => 'Konfirmasi kata sandi',
            ]
        );

        if ($validator->fails()) {
            $this->kembaliDenganError($validator->errors(), $data, '/register');
        }

        if (!ctype_digit($data['nomor_induk'])) {
            $this->kembaliDenganError(['nomor_induk' => ['NIM hanya boleh berisi angka.']], $data, '/register');
        }

        if (strlen($password) > 72 || str_contains($password, "\0")) {
            $this->kembaliDenganError(['password' => ['Gunakan kata sandi yang lebih pendek dan valid.']], $data, '/register');
        }

        if ($password !== $konfirmasi) {
            $this->kembaliDenganError(
                ['password_confirmation' => ['Konfirmasi kata sandi tidak cocok.']],
                $data,
                '/register'
            );
        }

        $pengguna = new Pengguna();
        $pesanDuplikat = ['email' => ['Email atau NIM sudah terdaftar.']];

        if ($pengguna->emailAtauNimTerdaftar($data['email'], $data['nomor_induk'])) {
            $this->kembaliDenganError($pesanDuplikat, $data, '/register');
        }

        try {
            $pengguna->create($data + [
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'peran' => 'mahasiswa',
            ]);
        } catch (PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) !== 1062) {
                throw $e;
            }

            $this->kembaliDenganError($pesanDuplikat, $data, '/register');
        }

        $this->sukses('Registrasi berhasil. Silakan masuk dengan akun baru.', '/login');
    }

    public function logout(Request $request): void
    {
        Auth::logout();
        redirect('/login');
    }
}
