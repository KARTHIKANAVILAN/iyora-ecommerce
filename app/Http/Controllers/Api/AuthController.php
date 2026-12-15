<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        // 1. Validate customer details
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        // 2. Create customer
        $user = User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
        ]);

        // 3. Generate API token
        $token = $user->createToken('auth_token')->plainTextToken;

        // 4. Return response
        return response()->json([
            'message' => 'Customer registered successfully',
            'user' => $user,
            'token' => $token,
        ], 201);
    }
    public function login(Request $request)
{
    // 1. Validate login details
    $validatedData = $request->validate([
        'email' => 'required|email',
        'password' => 'required|string',
    ]);

    // 2. Find customer by email
    $user = User::where('email', $validatedData['email'])->first();

    // 3. Verify password
    if (!$user || !Hash::check($validatedData['password'], $user->password)) {
        return response()->json([
            'message' => 'Invalid email or password',
        ], 401);
    }

    // 4. Generate API token
    $token = $user->createToken('auth_token')->plainTextToken;

    // 5. Return response
    return response()->json([
        'message' => 'Login successful',
        'user' => $user,
        'token' => $token,
    ]);
}

    public function logout(Request $request)
    {
        // 1. Revoke the token that was used to authenticate the current request
        $request->user()->currentAccessToken()->delete();

        // 2. Return response
        return response()->json([
            'message' => 'Logout successful',
        ]);
    }
    public function profile(Request $request)
    {
       return response()->json([
        'message' => 'Customer profile fetched successfully',
        'user' => $request->user(),
    ]);
    }
}