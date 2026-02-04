<?php

namespace App\Http\Controllers\Api\v1;

use App\Models\foodItems;
use Illuminate\Http\Request;
use App\Http\services\v1\FoodService; 
use App\Http\Controllers\Controller;


class FoodItemsController extends Controller
{
   

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request, FoodService $foodService)    
    {
        try {
            $items = $foodService->createFoodItem($request->all());
            return response()->json($items, 201);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    
    /**
     * Display the specified resource.
     */
    public function show(Request $request, FoodService $foodService)
    {
         try {
            $foodItem = $foodService->showFoodItem( $request->all() );
            return response()->json($foodItem);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 404);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, FoodService $foodService)
    {
        try {
            $foodItem = $foodService->updateFoodItem($request->all());
            return response()->json($foodItem);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, FoodService $foodService)
    {
        try {
            $foodService->deleteFoodItem($request->all());
            return response()->json(['message' => 'Food item deleted successfully.']);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }
}
