<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Category;
use Illuminate\Http\JsonResponse;

class CategoryController
{
    /**
     * Display a listing of the resource.
     */
    /**
     * @unauthenticated
     */
    public function index(): JsonResponse
    {
        $categories = Category::get();

        return response()->json($categories);
    }
}
