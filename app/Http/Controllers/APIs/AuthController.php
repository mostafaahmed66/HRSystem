<?php

namespace App\Http\Controllers\APIs;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Register a new user via API.
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            "name"     => "required|string|max:255",
            "email"    => "required|email|unique:users,email",
            "password" => "required|confirmed|min:6",
        ]);

        $user = User::create([
            "name"     => $data['name'],
            "email"    => $data['email'],
            "password" => bcrypt($data['password']),
        ]);

        $token = $user->createToken("user_token")->plainTextToken;

        return response()->json([
            "status"  => 201,
            "data"    => $user,
            "token"   => $token,
            "message" => "User registered successfully",
        ], 201);
    }

    /**
     * Login an existing user via API.
     */
    public function login(Request $request)
    {
        $data = $request->validate([
            "email"    => "required|email",
            "password" => "required",
        ]);

        $user = User::where("email", $data['email'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return response()->json([
                "status"  => 401,
                "message" => "Invalid email or password",
            ], 401);
        }

        $token = $user->createToken("user_token")->plainTextToken;

        return response()->json([
            "status"  => 200,
            "data"    => $user,
            "token"   => $token,
            "message" => "Login successful",
        ], 200);
    }

    /**
     * Logout the current user (revoke all tokens).
     */
    public function logout()
    {
        Auth::user()->tokens()->delete();

        return response()->json([
            "status"  => 200,
            "message" => "Logged out successfully",
        ], 200);
    }
}
