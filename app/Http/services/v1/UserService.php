<?php

namespace App\Http\services\v1;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use App\Exceptions\UserServiceException;


class UserService
{
    public function createUser(array $data): User
    {
        try {
                $validator = Validator::make($data, [
                    'name' => 'required|string|max:255',
                    'email' => 'required|string|email|max:255|unique:users',
                    'password' => 'required|string|min:8|confirmed',
                    'unique_id' => 'required|string|unique:users',
                    'role' => 'sometimes|string',
                    'is_active' => 'sometimes|boolean',
                    'profile_photo' => 'sometimes|string',
                    'phone_number' => 'sometimes|string',]);
                if ($validator->fails()) {
                    throw new UserServiceException("Validation failed.", 422);
                }
                else {
                    $user = User::create([
                        'name' => $data['name'],
                        'email' => $data['email'],
                        'password' => Hash::make($data['password']),
                        'unique_id' => $data['unique_id'],
                        'role' => $data['role'] ?? 'user',
                        'is_active' => $data['is_active'] ?? true,
                        'profile_photo' => $data['profile_photo'] ?? null,
                        'phone_number' => $data['phone_number'] ?? null,
                    ]);
                    return $user;
                }
        } catch (\Throwable $th) {
            throw new UserServiceException("Error while creating user: " . $th->getMessage(), 422);
        }
    }

    public function authenticateUser(string $email, string $password): ?User
    {
        try {
            $user = User::where('email', $email)->first();
            if ($user && Hash::check($password, $user->password)) {
                return $user;
            }
            return null;
        } catch (\Throwable $th) {
            throw new UserServiceException("Error while authenticating user: " . $th->getMessage(), 500);
        }
    }

    public function updateUser(User $user, array $data): User
    {
        try {

            $validator = Validator::make($data, [
                'name' => 'sometimes|string|max:255',
                'email' => 'sometimes|string|email|max:255|unique:users,email,' . $user->id,
                'password' => 'sometimes|string|min:8|confirmed',
                'unique_id' => 'sometimes|string|unique:users,unique_id,' . $user->id,
                'role' => 'sometimes|string',
                'is_active' => 'sometimes|boolean',
                'profile_photo' => 'sometimes|string',
                'phone_number' => 'sometimes|string',
            ]);
            if ($validator->fails()) {
                throw new ValidationException($validator);
            }
            if (isset($data['name'])) {
                $user->name = $data['name'];
            }
            if (isset($data['email'])) {
                $user->email = $data['email'];
            }
            if (isset($data['password'])) {
                $user->password = Hash::make($data['password']);
            }
            if (isset($data['role'])) {
                $user->role = $data['role'];
            }
            if (isset($data['is_active'])) {
                $user->is_active = $data['is_active'];
            }
            if (isset($data['profile_photo'])) {
                $user->profile_photo = $data['profile_photo'];
            }
            if (isset($data['phone_number'])) {
                $user->phone_number = $data['phone_number'];
            }

            $user->save();
            return $user;
        } catch (\Throwable $th) {
            throw new UserServiceException("Error while updating user: " . $th->getMessage(), 422);
        }
    }

    public function getUserByUniqueId(string $uniqueId) : ?User
    {
        try {
            return User::where('unique_id', $uniqueId)->first();
        } catch (\Throwable $th) {
            throw new UserServiceException("Error while finding user: " . $th->getMessage(), 422);
        }
    }
    
}