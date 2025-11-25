<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Auth\RegisterRequest;
use App\Http\Requests\Api\V1\Auth\LoginRequest;
use App\Http\Resources\Api\V1\UserResource;
use App\Services\Auth\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    protected AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    // POST /api/v1/register
    public function register(RegisterRequest $request)
    {
        // dd($request->validated());
        $user = $this->authService->register($request->validated());
        $token = $this->authService->createToken($user);

        return response()->json([
            'data' => new UserResource($user),
            'token' => $token,
        ], 201);
    }

    // POST /api/v1/login
    public function login(LoginRequest $request)
    {
        $credentials = $request->validated();

        if (! Auth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => ['Invalid credentials.'],
            ]);
        }

        $user = Auth::user();
        $token = $this->authService->createToken($user);

        return response()->json([
            'data' => new UserResource($user),
            'token' => $token,
        ]);
    }

    // POST /api/v1/logout
    public function logout(Request $request)
    {
        $this->authService->revokeCurrentToken($request);
        return response()->json(null, 204);
    }

    // GET /api/v1/me
    public function me(Request $request)
    {
        return new UserResource($request->user());
    }
}
