<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\Api\V1\UserUpdateRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController
{
    public function show(Request $request): User
    {
        return $request->user();
    }

    public function update(UserUpdateRequest $request): JsonResponse
    {
        $request->user()->update($request->validated());

        return response()->json(status: 200);
    }
}
