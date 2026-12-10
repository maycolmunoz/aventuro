<?php

namespace App\Http\Controllers\Auth;

use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\RateLimiter;

class AuthenticatedSessionController
{
    /**
     * Handle an incoming authentication request.
     */
    /**
     * @unauthenticated
     */
    public function store(LoginRequest $request): JsonResponse
    {
        $request->ensureIsNotRateLimited();

        if (! $token = auth()->attempt($request->only(['email', 'password']))) {
            RateLimiter::hit($request->throttleKey());

            return response()->json(['error' => 'Unauthorized'], 401);
        }

        RateLimiter::clear($request->throttleKey());

        return response()->json([
            'user' => auth()->user(),
            'token' => $token,
        ]);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(): JsonResponse
    {
        auth()->logout();

        return response()->json(status: 200);
    }
}
