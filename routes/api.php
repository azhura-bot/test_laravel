

// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Auth;

Route::post('/login-api', function (Request $request) {
    if (!Auth::attempt($request->only('email', 'password'))) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }

    $user = Auth::user();
    $token = $user->createToken('API Token')->accessToken;

    return response()->json([
        'access_token' => $token,
        'token_type'   => 'Bearer',
        'expires_in'   => 3600
    ]);
});

//Route::middleware('auth:api')->get('/user', function (Request $request) {
   // return $request->user();
//});
