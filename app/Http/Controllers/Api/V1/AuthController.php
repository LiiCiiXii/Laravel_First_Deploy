<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Exception;
use App\Models\User;
use Illuminate\Support\Facades\Validator; // Add this
use Illuminate\Support\Facades\Log; // Add this for debugging

class AuthController extends Controller
{
    public function register(Request $request){
        try{
            Log::info('Registration attempt', $request->all()); // Debug logging

            // Validate request first
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users',
                'password' => 'required|min:6',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            Log::info('User created successfully', ['user_id' => $user->id]);

            return response()->json([
                "message" => "User Registered Successfully",
                "user" => $user
            ], 201);

        } catch(Exception $e){
            Log::error('Registration error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                "message" => "User Registration Failed",
                "error" => $e->getMessage(),
            ], 500);
        }
    }

    public function login(Request $request){
        try {
            $credentials = $request->validate([
                'email' => ['required', 'email'],
                'password' => ['required'],
            ]);

            // FIXED: Changed 'attemp' to 'attempt'
            if(!Auth::attempt($credentials)){
                return response()->json([
                    "status" => "error",
                    "message" => "Invalid Credentials",
                ], 401);
            }

            $user = Auth::user();
            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                "status" => "success",
                "message" => "Login Successful",
                'token' => $token,
                'user' => $user,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                "message" => "Login Failed",
                "error" => $e->getMessage(),
            ], 500);
        }
    }


    public function logout(Request $request){
        try {
            $request->user()->currentAccessToken()->delete();

            return response()->json([
                "message" => "Logout Successful",
            ]);
        } catch (\Exception $e) {
            return response()->json([
                "message" => "Logout Failed",
                "error" => $e->getMessage(),
            ], 500);
        }
    }
}
