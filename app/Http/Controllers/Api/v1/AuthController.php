<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\services\v1\UserService;

class AuthController extends Controller
{
    public function authenticate(Request $request, UserService $userService)
    {
        $data = $request->only(['email', 'password']);
        $user = $userService->authenticateUser($data['email'], $data['password']);
        if ($user) {
            $token = $user->createToken('token')->plainTextToken;
            return response()->json(['message' => 'Login successful', 'user' => $user, 'token' => $token]);
        }
        return response()->json(['message' => 'Invalid credentials'], 401);
    }
}
