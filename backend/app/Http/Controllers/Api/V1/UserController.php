<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\Api\V1\UserUpdateRequest;
use Illuminate\Http\Request;

class UserController
{
    /**
     * Display the specified resource.
     */
    public function show(Request $request)
    {
        return $request->user();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserUpdateRequest $request)
    {
        $request->user()->update($request->validated());
    }
}
