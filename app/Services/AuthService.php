<?php

namespace App\Services;

use App\Repositories\Auth\AuthRepositoryInterface;
use App\DTOs\AuthResult;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use Exception;

class AuthService
{
    public function __construct(
        private readonly AuthRepositoryInterface $repo
    ) {}

    /**
     * Central error handler
     */
    private function handle(\Closure $callback, mixed $default = null): mixed
    {
        try {
            return $callback();
        } catch (QueryException $e) {
            Log::error('Database Error: ' . $e->getMessage());
            return $default;
        } catch (Exception $e) {
            Log::error('General Error: ' . $e->getMessage());
            return $default;
        }
    }

    public function register(array $data): ?AuthResult
    {
        return $this->handle(function () use ($data) {

            $user = $this->repo->create($data);
            $user->refresh();

            $token = $this->repo->createToken($user);

            return new AuthResult($user, $token);

        });
    }

    public function login(array $data): ?AuthResult
    {
        return $this->handle(function () use ($data) {

            $email = trim($data['email']);
            $user = $this->repo->findByEmail($email);

            if (!$user || !Hash::check($data['password'], $user->password)) {
                return null;
            }

            $token = $this->repo->createToken($user);

            return new AuthResult($user, $token);

        });
    }

    public function profile(int $id)
    {
        return $this->handle(fn () => $this->repo->findById($id));
    }

    public function updateProfile(int $id, array $data)
    {
        return $this->handle(fn () => $this->repo->update($id, $data));
    }

    public function changePassword(int $id, string $currentPassword, string $newPassword): bool
    {
        return $this->handle(function () use ($id, $currentPassword, $newPassword) {

            $user = $this->repo->findById($id);

            if (!$user || !Hash::check($currentPassword, $user->password)) {
                return false;
            }

            $user->update([
                'password' => $newPassword
            ]);

            return true;

        }, false);
    }

    public function logout(): void
    {
        $this->handle(function () {

            $user = $this->repo->currentUser();

            if ($user) {
                $this->repo->revokeTokens($user);
            }

        });
    }

    public function me()
    {
        return $this->repo->currentUser();
    }
}