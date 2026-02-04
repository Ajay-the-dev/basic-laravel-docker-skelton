<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\services\v1\UserService;

// app/Http/services/v1/UserService.php
class UserController extends Controller
{
    public function register(Request $request, UserService $userService)
    {
        $data = $request->only([
            'name',
            'email',
            'password',
            'password_confirmation',
            'unique_id',
            'role',
            'is_active',
            'profile_photo',
            'phone_number',
        ]);

        // return response()->json($data);
        try {
            $user = $userService->createUser($data);
            return response()->json(['message' => 'User registered successfully', 'user' => $user], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
    }

    public function update(Request $request, UserService $userService)
    {
        $data = $request->only([
            'name',
            'email',
            'password',
            'password_confirmation',
            'role',
            'is_active',
            'profile_photo',
            'phone_number',
            'unique_id'
        ]);

        try {
            $user = $userService->getUserByUniqueId($data['unique_id']);
            if(empty($user)) {
                return response()->json(['message' => 'User not found'], 404);
            }
            else {
                $updatedUser = $userService->updateUser($user, $data);
                return response()->json(['message' => 'User updated successfully', 'user' => $updatedUser]);
            }
        } catch (\Throwable $th) {
            return response()->json(['errors' => $th->getMessage()], 422);
        }

    }

    public function show(Request $request, UserService $userService)
    {
        try {
            $uniqueId = $request->input('unique_id');
            $user = $userService->getUserByUniqueId($uniqueId);
            if(empty($user)) {
                return response()->json(['message' => 'User not found'], 404);
            }
            else {
                return response()->json(['user' => $user]);
            }
        } catch (\Throwable $th) {
            return response()->json(['errors' => $th->getMessage()], 422);
        }
    }


    public function destroy(Request $request, UserService $userService)
    {
        try {
            $uniqueId = $request->input('unique_id');
            $user = $userService->getUserByUniqueId($uniqueId);
            if(empty($user)) {
                return response()->json(['message' => 'User not found'], 404);
            }
            else {
                $user->delete();
                return response()->json(['message' => 'User deleted successfully']);
            }
        } catch (\Throwable $th) {
            return response()->json(['errors' => $th->getMessage()], 422);
        }
    }
}
