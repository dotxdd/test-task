<?php

namespace Modules\Patient\App\Http\Controllers\Api;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;

    /**
     * @OA\Info(
     *      version="1.0.0",
     *      title="Patient Results API -test case swagger",
     *      description="API for patient authentication and results retrieval"
     * )
     */

class AuthController extends Controller
{
    public function __construct() {
        $this->middleware('auth:api', ['except' => ['login']]);
    }

    /**
     * @OA\Post(
     *     path="/api/login",
     *     summary="Sign in",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"login","password"},
     *             @OA\Property(property="login", type="string", example="PiotrKowalski"),
     *             @OA\Property(property="password", type="string", example="1983-04-12"),
     *         ),
     *     ),
     *     @OA\Response(response=200, description="Success"),
     *     @OA\Response(response=401, description="Unauthorized")
     * )
     */
    public function login(Request $request)
    {
        $credentials = $request->only('login', 'password');

        if (!$token = auth('api')->attempt($credentials)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return $this->respondWithToken($token);
    }

    protected function respondWithToken($token)
    {
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60
        ]);
    }
}