<?php

namespace App\DTOs;

use App\Models\User;

class AuthResult
{
    public User $user;
    public string $token;

    public function __construct(User $user, string $token)
    {
        $this->user = $user;
        $this->token = $token;
    }
}
