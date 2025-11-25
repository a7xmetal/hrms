<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function register(array $data): User
    {
        $data['password'] = bcrypt($data['password']);
        return User::create($data);
    }

    public function createToken(User $user, string $name = 'api-token'): string
    {
        return $user->createToken($name)->accessToken;
    }

    public function revokeCurrentToken($request): void
    {
        $token = $request->user()->token();
        if ($token) {
            $token->revoke();
        }
    }
}
