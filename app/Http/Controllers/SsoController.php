<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Firebase\JWT;

class SsoController extends Controller
{
    public function issue(Request $req)
    {
        $user = $req->user();
        $now = time();
        $exp = $now + (int) env('JWT_TTL', 900);

        $role = 'user';

        if ($user->role_tapd == 1) {
            $role = 'tapd';
        } elseif ($user->role_pergeseran == 1 || $user->role_pergeseran == 2) {
            $role = 'pergeseran';
        } elseif ($user->status_verifikator == 1) {
            $role = 'verifikator';
        } elseif ($user->role_kkpd == 1) {
            $role = 'kkpd';
        }

        // Payload JWT
        $claims = [
            'iss' => env('JWT_ISS', 'http://localhost:8000'),
            'aud' => env('JWT_AUD', 'http://localhost:3001'),
            'iat' => $now,
            'nbf' => $now - 5,
            'exp' => $exp,

            // PEG ID - WAJIB
            'sub' => (string) $user->id_pegawai,

            // INFORMASI PEGAWAI
            'email' => $user->email,
            'nama'  => $user->nama,
            'jabatan' => $user->posisi ?? null,
            'role' => $role,

            // Opsional tambahan untuk frontend
            'golongan' => $user->golongan->nama_golongan ?? null,
            'pangkat'  => $user->golongan->nama_pangkat ?? null,
            'bidang' => $user->bidang->nama_bidang ?? null,
            'sub_bidang' => $user->subBidang->nama_sub ?? null,
        ];

        // Generate JWT (RS256)
        $priv = file_get_contents(base_path(env('JWT_PRIVATE_KEY_PATH')));
        $jwt = \Firebase\JWT\JWT::encode($claims, $priv, 'RS256');

        // Mode JSON untuk API-based SSO
        if ($req->wantsJson()) {
            return response()->json(['token' => $jwt, 'exp' => $exp]);
        }

        // Untuk Express (POST bridge)
        $callback = $req->input('callback', 'http://localhost:3001/sso/callback');
        $redirect = $req->input('redirect', 'http://localhost:3000/dashboard');

        return response()->view('post_token', [
            'callback' => $callback,
            'token' => $jwt,
            'redirect' => $redirect,
        ]);
    }

    public function jwks()
    {
        $pub = file_get_contents(base_path(env('JWT_PUBLIC_KEY_PATH')));
        return response()->json([
            'alg' => 'RS256',
            'kty' => 'RSA',
            'use' => 'sig',
            'pem' => $pub
        ]);
    }

    public function logoutSso(Request $req)
    {
        $user = $req->user();

        // Notifikasi Express untuk hapus session
        if ($user) {
            try {
                Http::withOptions([
                    'verify' => false,
                    'timeout' => 3,
                ])->post('http://localhost:3001/sso/logout', [
                    'email' => $user->email,
                ]);
            } catch (\Throwable $e) {
                \Log::warning('Failed Express logout: ' . $e->getMessage());
            }
        }

        Auth::logout();
        $req->session()->invalidate();
        $req->session()->regenerateToken();

        return redirect('http://localhost:3001/sso/front-logout');
    }
}