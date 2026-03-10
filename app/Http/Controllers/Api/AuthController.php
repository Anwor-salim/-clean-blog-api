<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AuthService;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\UpdateProfileRequest;
use App\Http\Requests\Auth\ChangePasswordRequest;
use App\Http\Resources\AuthResource;
use App\Http\Resources\UserResource;
use App\Traits\ApiResponse;
use Symfony\Component\HttpFoundation\Response;

class AuthController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly AuthService $service
    ) {}

    public function register(RegisterRequest $request)
    {
        $result = $this->service->register($request->validated());

        if (!$result) {
            return $this->error('Registration failed', Response::HTTP_BAD_REQUEST);
        }

        return $this->success(
            new AuthResource($result),
            'User registered successfully',
            Response::HTTP_CREATED
        );
    }

    public function login(LoginRequest $request)
    {
        $result = $this->service->login($request->validated());

        if (!$result) {
            return $this->error('Invalid credentials', Response::HTTP_UNAUTHORIZED);
        }

        return $this->success(
            new AuthResource($result),
            'Login successful',
            Response::HTTP_OK
        );
    }

    /**
     * GET auth/profile
     */
    public function profile()
    {
        $user = $this->service->me();

        if (!$user) {
            return $this->error('Unauthenticated', Response::HTTP_UNAUTHORIZED);
        }

        return $this->success(
            new UserResource($user),
            'Profile fetched successfully',
            Response::HTTP_OK
        );
    }

    /**
     * PUT auth/profile
     */
    public function update(UpdateProfileRequest $request)
    {
        $user = $this->service->me();

        if (!$user) {
            return $this->error('Unauthenticated', Response::HTTP_UNAUTHORIZED);
        }

        $updated = $this->service->updateProfile(
            $user->id,
            $request->validated()
        );

        return $this->success(
            new UserResource($updated),
            'Profile updated successfully',
            Response::HTTP_OK
        );
    }

    public function logout()
    {
        $this->service->logout();

        return $this->success(
            null,
            'Logged out successfully',
            Response::HTTP_OK
        );
    }

    /**
     * لو حاب تضيف تغيير كلمة المرور
     */
    public function changePassword(ChangePasswordRequest $request)
    {
        $user = $this->service->me();

        if (!$user) {
            return $this->error('Unauthenticated', Response::HTTP_UNAUTHORIZED);
        }

        $changed = $this->service->changePassword(
            $user->id,
            $request->current_password,
            $request->new_password
        );

        if (!$changed) {
            return $this->error(
                'Current password is incorrect',
                Response::HTTP_BAD_REQUEST
            );
        }

        return $this->success(
            null,
            'Password changed successfully',
            Response::HTTP_OK
        );
    }
}