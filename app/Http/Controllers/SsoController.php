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

        $claims = [
            'iss' => env('JWT_ISS', 'http://localhost:8000'),
            'aud' => env('JWT_AUD', 'http://localhost:3001'),
            'iat' => $now,
            'nbf' => $now - 5,
            'exp' => $exp,
            'sub' => (string) $user->id,
            'email' => $user->email,
            'name' => $user->name,
            'role' => $user->role ?? 'user',
        ];

        $priv = file_get_contents(base_path(env('JWT_PRIVATE_KEY_PATH')));
        $jwt = \Firebase\JWT\JWT::encode($claims, $priv, 'RS256');

        // mode JSON tetap sama jika diperlukan
        if ($req->wantsJson()) {
            return response()->json(['token' => $jwt, 'exp' => $exp]);
        }

        $callback = $req->input('callback', 'http://localhost:3001/sso/callback');
        $redirect = $req->input('redirect', 'http://localhost:3000/dashboard');

        // ⬇️ kirim key 'token', bukan 'jwt'
        return response()->view('post_token', [
            'callback' => $callback,
            'token' => $jwt,
            'redirect' => $redirect,
        ]);
    }


    public function jwks()
    {
        $pub = file_get_contents(base_path(env('JWT_PUBLIC_KEY_PATH')));
        return response()->json(['alg' => 'RS256', 'kty' => 'RSA', 'use' => 'sig', 'pem' => $pub]);
    }

    public function logoutSso(Request $req)
    {
        Auth::logout();
        $req->session()->invalidate();
        $req->session()->regenerateToken();

        return redirect('http://localhost:3001/sso/front-logout');
    }
}
