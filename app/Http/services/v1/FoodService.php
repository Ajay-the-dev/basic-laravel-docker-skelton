<?php

namespace App\Http\services\v1;

use App\Models\foodCategory;
use App\Models\foodItems;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use App\Exceptions\FoodServiceException;


class FoodService
{
    public function createFoodCategory(array $data)
    {
        try {
                $validator = Validator::make($data,[
                    'category_name' => 'required|string|max:255',
                    'category_description' => 'sometimes|string',
                    'category_code' => 'required|string|max:7',
                    'is_active' => 'sometimes|boolean'
                ]);

                if($validator->fails())
                {
                    throw new FoodServiceException("Validation failed.", 422);
                }
                else {
                    $foodCategory = foodCategory::create([
                        'category_name' => $data['category_name'],
                        'category_description' => $data['category_description'],
                        'category_code' => $data['category_code'],
                        'is_active' => $data['is_active'] ?? true
                    ]);
                    return $foodCategory;
                }


        } catch (\Throwable $th) {
            throw new FoodServiceException("Error while saving new category.", 500);
        }
    }

    public function getFoodCategoryByCode(string $categoryCode)
    {
        return foodCategory::where('category_code', $categoryCode)->first();
    }

    public function updateFoodCategory(array $data)
    {
        try {
             $validator = Validator::make($data,[
                    'category_name' => 'required|string|max:255',
                    'category_description' => 'sometimes|string',
                    'category_code' => 'required|string|max:7',
                    'is_active' => 'sometimes|boolean'
                ]);

                if($validator->fails())
                {
                    throw new FoodServiceException("Validation failed.", 422);
                }
                else {
                   $foodCategory = $this->getFoodCategoryByCode($data['category_code']);
                    if(!$foodCategory)
                    {
                        throw new FoodServiceException("Category not found.", 404);
                    }
                    else{
                        if (isset($data['category_name'])) {
                            $foodCategory->category_name = $data['category_name'];
                        }
                        if (isset($data['category_description'])) {
                            $foodCategory->category_description = $data['category_description'];
                        }
                        if (isset($data['is_active'])) {
                            $foodCategory->is_active = $data['is_active'];
                        }
                        $foodCategory->save();
                        return $foodCategory;
                    }
                }
        } catch (\Throwable $th) {
            throw new FoodServiceException("Error while editing new category.", 500);
        }
    }


    public function deleteFoodCategory(string $categoryCode)
    {
        try {
            $foodCategory = $this->getFoodCategoryByCode($categoryCode);
            if(!$foodCategory)
            {
                throw new FoodServiceException("Category not found.", 404);
            }
            else{
                $foodCategory->delete();
                return true;
            }
        } catch (\Throwable $th) {
            throw new FoodServiceException("Error while deleting category.", 500);
        }
    }


    public function createFoodItem(array $data)
    {
        $validator = Validator::make($data,[
            'food_label' => 'required|string|max:255',
            'food_code' => 'required|string|max:7',
            'category_id' => 'sometimes|integer|exists:food_categories,id',
            'tax_rate_id' => 'sometimes|integer|exists:tax_rates,id',
            'price' => 'required|numeric|min:0'
        ]);

        if ($validator->fails()) {
            throw new FoodServiceException("Validation failed.", 422);
        }
        else {
            try {
                $foodItem = foodItems::create([
                    'food_label' => $data['food_label'],
                    'food_code' => $data['food_code'],
                    'category_id' => $data['category_id'] ?? null,
                    'tax_rate_id' => $data['tax_rate_id'] ?? null,
                    'price' => $data['price']
                ]);
                return $foodItem;
            } catch (\Throwable $th) {
                throw new FoodServiceException("Error while creating food item: " . $th->getMessage(), 500);
            }
        }
    }

    public function showFoodItem(array $data)
    {
        try {
            if(isset($data["food_code"]))
            {
                $foodItem = FoodItems::where('food_code', $data["food_code"])->firstOrFail();
            }
            else{
                $foodItem = FoodItems::where('id', $data["id"])->firstOrFail();
            }

            return $foodItem ?? null;
        } catch (\Throwable $th) {
            throw new FoodServiceException("Food item not found.", 404);
        }
    }

    public function updateFoodItem(array $data)
    {
        try{
            $validator = Validator::make($data,[
            'food_label' => 'sometimes|string|max:255',
            'food_code' => 'required|string|max:7',
            'category_id' => 'sometimes|integer|exists:food_categories,id',
            'tax_rate_id' => 'sometimes|integer|exists:tax_rates,id',
            'price' => 'sometimes|numeric|min:0'
        ]);

        if ($validator->fails()) {
            throw new FoodServiceException("Validation failed.", 422);
        }
        else {
                $foodItem = $this->showFoodItem(['food_code' => $data['food_code']]);
                if(!$foodItem)
                {
                    throw new FoodServiceException("Food item not found.", 404);
                }
                else{
                    if (isset($data['food_label'])) {
                        $foodItem->food_label = $data['food_label'];
                    }
                    if (isset($data['category_id'])) {
                        $foodItem->category_id = $data['category_id'];
                    }
                    if (isset($data['tax_rate_id'])) {
                        $foodItem->tax_rate_id = $data['tax_rate_id'];
                    }
                    if (isset($data['price'])) {
                        $foodItem->price = $data['price'];
                    }
                    $foodItem->save();
                    return $foodItem;
                }
            }

        }
        catch (\Throwable $th) {
            throw new FoodServiceException("Error while updating food item: " . $th->getMessage(), 500);
        }
    }


    public function deleteFoodItem(array $data)
    {
        try {
            $foodItem = $this->showFoodItem($data);
            if(!$foodItem)
            {
                throw new FoodServiceException("Food item not found.", 404);
            }
            else{
                $foodItem->delete();
                return true;
            }
        } catch (\Throwable $th) {
            throw new FoodServiceException("Error while deleting food item.", 500);
        }
    }
    
}