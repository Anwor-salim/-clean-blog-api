<?php

namespace App\Repositories\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthRepository implements AuthRepositoryInterface
{
     public function create(array $data)
    {
        return User::create($data);
    }

    public function findByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }

    public function findByid($id): ?User
    {
        return User::where('id', $id)->first();
    }

    public function currentUser(): ?User
    {
        return Auth::user();
    }

    public function createToken(User $user): string
    {
        return $user->createToken('auth_token')->plainTextToken;
    }

    public function revokeTokens(User $user): void
    {
        $user->tokens()->delete();
    }

     public function update($id, array $data)
    {
        $user = User::find($id);
        if (!$user) return null;

        $user->update($data);
        return $user;
    }
}
