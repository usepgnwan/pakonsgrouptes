<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request; 
use App\Http\Helpers\Response as ResponseApi;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

/**
 * @OA\Info(
 *     title="Apps Api Pakons Group",
 *     version="1.0.0",
 *     description="Test Backend Apps Api Pakons Group"
 * )
 * @OA\Server(
 *     url="/api",
 *     description="Api Documentation"
 * )
 * @OA\PathItem(path="/api")
 *
 * @OA\SecurityScheme(
 *     securityScheme="sanctum",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT"
 * ) 
 */
class AuthController extends Controller
{
    use ResponseApi;
   /**
     * @OA\Get(
     *     path="/profile",
     *     tags={"Auth"},
     *     summary="Get User Claim",
     *     description="cek data user.",
     *     security={{"sanctum":{}}},
     * @OA\Parameter(
     *         name="X-api-token",
     *         in="header",
     *         required=true,
     *         description="Secretkey",
     *         @OA\Schema(type="string", example="Ap45_p4k0nSGr0up")
     * ),
     *     @OA\Response(
     *         response=200,
     *         description="Data user profile berhasil diambil",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="string", example="success"),
     *             @OA\Property(property="message", type="string", example="All data"),
     *         )
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Request gagal",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="string", example="failed"),
     *             @OA\Property(property="message", type="string", example="Invalid request")
     *         )
     *     ),
     * )
     */
    public function profile(Request $request){ 
        return $this->responseapi("Data profile berhasil diambil",true,200, $request->user());
    }

    /**
     * @OA\Post(
     *     path="/auth/login",
     *     tags={"Auth"},
     *     summary="Login user dan mendapatkan token,",
     *     description="Endpoint login user menggunakan email dan password. Mengembalikan token akses jika login berhasil. token exp 7hari",
     *  @OA\Parameter(
     *         name="X-api-token",
     *         in="header",
     *         required=true,
     *         description="Secretkey",
     *         @OA\Schema(type="string", example="Ap45_p4k0nSGr0up")
     * ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"email","password"},
     *             @OA\Property(property="email", type="string", example="test@example.com"),
     *             @OA\Property(property="password", type="string", example="password"),
     * 
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Login berhasil",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="string", example="success"),
     *             @OA\Property(property="message", type="string", example="Login berhasil"),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="user", type="object",
     *                     @OA\Property(property="id", type="integer", example=3),
     *                     @OA\Property(property="name", type="string", example="Test User"),
     *                     @OA\Property(property="email", type="string", example="test@example.com"),
     *                     @OA\Property(property="phone", type="string", nullable=true, example=null),
     *                     @OA\Property(property="created_at", type="string", format="date-time", example="2025-10-05T10:07:21.000000Z"),
     *                     @OA\Property(property="updated_at", type="string", format="date-time", example="2025-10-05T10:07:21.000000Z"), 
     *                 )
     *             ),
     *             @OA\Property(property="access_token", type="string", example="1|Apps_pakonsgroupLxscasQxxxxxxx")
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Token tidak valid atau sudah expired",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="string", example="failed"),
     *             @OA\Property(property="message", type="string", example="Token tidak valid atau sudah expired")
     *         )
     *     )
     * )
     */
    public function login(Request $request){
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'email'],
            'password'  => ['required', 'string'], 
 
        ]); 

        if ($validator->fails()) {
           return $this->responseapi("Validation failed.",false,400, $validator->errors());
        }

        $credential = $validator->validated();
     
        $user = User::where('email', $credential['email'])->first();

        if (! $user || ! Hash::check($credential['password'], $user->password)) { 
           return $this->responseapi("Email atau password salah",false,422);
        }
 
        $token = $user->createToken('login_token', ['*'], now()->addDays(7))->plainTextToken;  // aktif 7hari
        
        return $this->responseapi("Login Success",true,200,$user, $token);
    }

    /**
     * @OA\Post(
     *     path="/auth/logout",
     *     tags={"Auth"},
     *     summary="Logout user ",
     *     security={{"sanctum":{}}},
     *     description="Endpoint Logout memerlukan bearer.",
     *  @OA\Parameter(
     *         name="X-api-token",
     *         in="header",
     *         required=true,
     *         description="Secretkey",
     *         @OA\Schema(type="string", example="Ap45_p4k0nSGr0up")
     * ), 
     *     @OA\Response(
     *         response=200,
     *         description="Logout berhasil",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="string", example="success"),
     *             @OA\Property(property="message", type="string", example="Logout berhasil"), 
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Token tidak valid atau sudah expired",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="string", example="failed"),
     *             @OA\Property(property="message", type="string", example="Token tidak valid atau sudah expired")
     *         )
     *     )
     * )
     */
    public function logout(Request $request){
        $request->user()->currentAccessToken()->delete();
        return $this->responseapi("Logout berhasil",true,200);
    } 
    /**
     * @OA\Post(
     *     path="/auth/refresh-token",
     *     tags={"Auth"},
     *     summary="Refresh token",
     *     security={{"sanctum":{}}},
     *     description="Endpoint refresh token memerlukan bearer.",
     *  @OA\Parameter(
     *         name="X-api-token",
     *         in="header",
     *         required=true,
     *         description="Secretkey",
     *         @OA\Schema(type="string", example="Ap45_p4k0nSGr0up")
     * ), 
     *     @OA\Response(
     *         response=200,
     *         description="Refresh token berhasil di perbaharui",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="string", example="success"),
     *             @OA\Property(property="message", type="string", example="Refresh token berhasil di perbaharui"), 
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Email atau password salah",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="string", example="failed"),
     *             @OA\Property(property="message", type="string", example="Email atau password salah")
     *         )
     *     )
     * )
     */
    public function refresh(Request $request){
        $user = $request->user(); 
        $request->user()->currentAccessToken()->delete(); 
        $token = $user->createToken('api-token', ['*'], now()->addDays(7))->plainTextToken;  
        return $this->responseapi("Refresh token berhasil di perbaharui",true,200,$user, $token);
    }
}
