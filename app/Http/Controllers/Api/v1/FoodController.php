<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;    
use App\Http\services\v1\FoodService;


class FoodController extends Controller
{
    public function addCategory(Request $request, FoodService $foodService)
    {
        $data = $request->only([
            'category_name',
            'category_code',
            'category_description',
            'is_active'
        ]);
        try {

            $foodCategory = $foodService->createFoodCategory($data);
            return response()->json(['message' => 'category added successfully', 'category' => $foodCategory], 201);
        } catch (\Throwable $th) {
                return response()->json(['message' => $th->getMessage()], 404);
        }
    }

    public function editCategory(Request $request, FoodService $foodService)
    {
        $data = $request->only([
            'category_name',
            'category_code',
            'category_description',
            'is_active'
        ]);
        try {
            $updatedCategory = $foodService->updateFoodCategory($data);
            return response()->json(['message' => 'Category updated successfully', 'category' => $updatedCategory]);
        } catch (\Throwable $th) {
                return response()->json(['message' => $th->getMessage()], 404);
        }
    }

    public function deleteCategory(Request $request, FoodService $foodService)
    {
        try {
            $foodService->deleteFoodCategory($request->category_code);
            return response()->json(['message' => 'Category deleted successfully']);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage()], 404);
        }
    }

    public function showCategory(Request $request, FoodService $foodService)
    {
        try {
            $category = $foodService->getFoodCategoryByCode($request->category_code);
            return response()->json(['category' => $category]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage()], 404);
        }
    }
}
