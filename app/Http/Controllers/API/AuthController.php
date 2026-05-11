<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;

class AuthController extends Controller
{   
    // Register a new user
    public function register(RegisterRequest $request)
    {
        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
                'commission_rate' => $request->commission_rate ?? 0.00,
                'is_active' => true
            ]);
        
            return response()->json([
                'message' => 'Registration successfully.',
                'token' => $user->createToken('token')->plainTextToken,
                'user' => $user
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    // Login user
    public function login(LoginRequest $request) {
        try {
            $credentials = $request->only('email', 'password');

            // Validate credentials
            if (!Auth::attempt($credentials)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid credentials'
                ], 422);
            }
            
            // Check if user is active
            $user = Auth::user();

            if (!$user->is_active) {
                return response()->json([
                    'success' => false,
                    'message' => 'Account disabled'
                ], 403);
            }

            // Generate token and return response
			return response()->json([
                'success' => true,
				'message' => 'LoggedIn successfully.',
                'token' => $user->createToken('api-token')->plainTextToken,
                'user' => $user
			], 200);
		} catch (\Exception $e) {
			return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ],500);
		}
    }
    
    // Logout user
    public function logout(Request $request)
    {
        $user = $request->user();
        if ($user) {
            $user->tokens()->delete();
        }

        return response()->json([
            'message' => 'Logged out successfully'
        ], 200);
    }
}