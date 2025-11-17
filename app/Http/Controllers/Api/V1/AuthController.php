<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
           'name'=>'required|string',
           'email'=>'required|email|unique:users',
           'password'=>'required|min:6',
           'role'=>'nullable|in:admin,vendor,customer'
        ]);

        $user = User::create([
           'name'=>$data['name'],
           'email'=>$data['email'],
           'password'=>Hash::make($data['password']),
           'role'=>$data['role'] ?? 'customer'
        ]);

        $token = JWTAuth::fromUser($user);

        return response()->json(['user'=>$user,'access_token'=>$token]);
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email','password');
        if (! $token = auth('api')->attempt($credentials)) {
            return response()->json(['error'=>'Invalid credentials'], 401);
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

    public function refresh()
    {
        return $this->respondWithToken(auth('api')->refresh());
    }

    public function me()
    {
        return response()->json(auth('api')->user());
    }

    public function logout()
    {
        auth('api')->logout();
        return response()->json(['message'=>'Logged out']);
    }
}
