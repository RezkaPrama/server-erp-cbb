<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthMobileController extends Controller
{
    /**
     * Create a new AuthController instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth:api', ['except' => ['login']]);
    }

    /**
     * Get a JWT via given credentials.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required',
            'password' => 'required',
        ]);
        
        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }
        
        $credentials = $request->only('username', 'password');
        
        if (!$token = auth()->guard('api')->attempt($credentials)) {
            return response()->json([
                'success' => false,
                'message' => 'Username or Password is incorrect'
            ], 401);
        }
        
        return $this->respondWithToken($token);
    }

    /**
     * Get the authenticated User.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function user()
    {
        $user = auth()->guard('api')->user();
        
        // Load the relationships
        $user->load(['branch', 'department', 'position']);
        
        // Format user data with included relationships
        $userData = [
            'id' => $user->id,
            'username' => $user->username,
            'name' => $user->name,
            'email' => $user->email,
            'image' => $user->image,
            'branch' => [
                'id' => $user->branch ? $user->branch->id_branch : null,
                'name' => $user->branch ? $user->branch->name : null,
            ],
            'department' => [
                'id' => $user->department ? $user->department->iddept : null,
                'name' => $user->department ? $user->department->departement : null,
            ],
            'position' => [
                'id' => $user->position ? $user->position->idjab : null,
                'name' => $user->position ? $user->position->jabatan : null,
            ],
            'created_at' => $user->created_at,
            'updated_at' => $user->updated_at,
        ];

        return response()->json([
            'success' => true,
            'user' => $userData
        ]);
    }

    /**
     * Log the user out (Invalidate the token).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout()
    {
        auth()->guard('api')->logout();

        return response()->json([
            'success' => true,
            'message' => 'Successfully logged out'
        ]);
    }

    /**
     * Refresh a token.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function refresh()
    {
        return $this->respondWithToken(auth()->guard('api')->refresh());
    }

    /**
     * Get the token array structure.
     *
     * @param  string $token
     *
     * @return \Illuminate\Http\JsonResponse
     */
    protected function respondWithToken($token)
    {
        $user = auth()->guard('api')->user();
        
        // Load the relationships
        $user->load(['branch', 'department', 'position']);
        
        // Format user data with included relationships
        $userData = [
            'id' => $user->id,
            'username' => $user->username,
            'name' => $user->name,
            'email' => $user->email,
            'image' => $user->image,
            'branch' => [
                'id' => $user->branch ? $user->branch->id_branch : null,
                'name' => $user->branch ? $user->branch->name : null,
            ],
            'department' => [
                'id' => $user->department ? $user->department->iddept : null,
                'name' => $user->department ? $user->department->departement : null,
            ],
            'position' => [
                'id' => $user->position ? $user->position->idjab : null,
                'name' => $user->position ? $user->position->jabatan : null,
            ],
            'created_at' => $user->created_at,
            'updated_at' => $user->updated_at,
        ];

        return response()->json([
            'success' => true,
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth()->guard('api')->factory()->getTTL() * 60,
            'user' => $userData
        ]);
    }
}