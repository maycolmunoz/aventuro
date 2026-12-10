<?php

namespace App\Http\Controllers\Auth;

use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class RegisteredUserController
{
    /**
     * @unauthenticated
     */
    public function store(RegisterRequest $request): JsonResponse
    {
        $user = User::create($request->validated());

        $token = auth()->login($user);

        return response()->json([
            'user' => $user,
            'token' => $token,
        ]);
    }
}
