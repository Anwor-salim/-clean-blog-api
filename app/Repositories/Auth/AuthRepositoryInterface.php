<?php

namespace App\Repositories\Auth;

use App\Models\User;

interface AuthRepositoryInterface
{
    public function create(array $data);

    public function findByEmail(string $email): ?User;
    public function findByid($id);
    public function currentUser(): ?User;

    public function createToken(User $user): string;

    public function revokeTokens(User $user): void;
    public function update($id,array $data);
}
