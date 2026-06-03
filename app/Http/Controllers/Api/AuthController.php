<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        try {

            // ✅ Basic validation
            $request->validate([
                'email' => 'required',
                'password' => 'required'
            ]);

            $email = $request->email;
            $password = $request->password;

            // Detect login field (email or username)
            $fieldType = filter_var($email, FILTER_VALIDATE_EMAIL)
                ? 'email'
                : 'username';

            // Attempt login
            if (!Auth::attempt([$fieldType => $email, 'password' => $password])) {
                return response()->json([
                    'status' => 401,
                    'message' => 'Invalid credentials',
                ], 401);
            }

            // Get authenticated user
            $user = User::where($fieldType, $email)->first();

            if (!$user) {
                return response()->json([
                    'status' => 404,
                    'message' => 'User not found',
                ], 404);
            }

            // Optional status check
            if (isset($user->status) && $user->status !== 'active') {
                return response()->json([
                    'status' => 403,
                    'message' => 'Your account is inactive',
                ], 403);
            }

            // ✅ Create Sanctum token
            $token = $user->createToken('authToken')->plainTextToken;

            return response()->json([
                'status' => 200,
                'access_token' => $token,
                'token_type' => 'Bearer',
                'user' => $user
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => 'Login failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
