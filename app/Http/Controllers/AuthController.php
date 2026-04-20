<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AuthController extends Controller
{
    // ───────────────────────────────────────────
    // Tampilkan halaman login
    // ───────────────────────────────────────────
    public function showLogin()
    {
        // Kalau sudah login, langsung ke dashboard
        if (session('refreshToken')) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    // ───────────────────────────────────────────
    // Proses login → kirim ke webservice eksternal
    // ───────────────────────────────────────────
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:3',
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        try {
            // Kirim POST ke webservice
            $response = Http::timeout(10)->post(
                'https://jwt-auth-eight-neon.vercel.app/login',
                [
                    'email'    => $request->email,
                    'password' => $request->password,
                ]
            );

            // Cek apakah response berhasil dan ada refreshToken
            if ($response->successful() && isset($response->json()['refreshToken'])) {
                $data = $response->json();

                // Simpan token dan info user di session
                session([
                    'refreshToken' => $data['refreshToken'],
                    'user_email'   => $request->email,
                ]);

                return redirect()->route('dashboard')
                    ->with('success', 'Login berhasil! Selamat datang.');
            }

            // Webservice menolak (401 atau response tidak ada token)
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Email atau password salah.');

        } catch (\Exception $e) {
            // Koneksi ke webservice gagal
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Gagal terhubung ke server autentikasi. Coba lagi.');
        }
    }

    // ───────────────────────────────────────────
    // Proses logout → kirim ke webservice eksternal
    // ───────────────────────────────────────────
    public function logout()
    {
        try {
            // Kirim token ke webservice untuk invalidasi
            Http::timeout(10)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . session('refreshToken'),
                ])
                ->post('https://jwt-auth-eight-neon.vercel.app/logout');

        } catch (\Exception $e) {
            // Tetap logout meski webservice gagal diakses
        }

        // Hapus semua data session
        session()->flush();

        return redirect()->route('login')
            ->with('success', 'Berhasil logout. Sampai jumpa!');
    }
}