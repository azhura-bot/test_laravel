<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SsoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});

// === STATUS SSO (PUBLIC, TANPA REDIRECT) ===
Route::get('/sso/status', function (Request $req) {
    if (!Auth::check()) {
        return response()->json(['ok' => false], 401);
    }
    $u = $req->user();
    return response()->json([
        'id'    => (string) $u->id,
        'email' => $u->email,
        'name'  => $u->name,
    ]);
})->name('sso.status');

// === ISSUE TOKEN (HANYA UNTUK USER YANG SUDAH LOGIN) ===
Route::middleware(['auth'])->group(function () {
    Route::match(['GET','POST'], '/sso/issue', [SsoController::class, 'issue'])->name('sso.issue');
});

Route::get('/.well-known/jwks.json', [SsoController::class, 'jwks']);
Route::post('/sso/logout', [SsoController::class, 'logoutSso'])->name('logout.sso');
Route::get('/sso/logout', function () {
    return redirect('/');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
