<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class foodCategory extends Model
{
    protected $table = "food_categories";
    protected $fillable = [
        'category_name',
        'category_code',
        'category_description',
        'is_active',
    ];


}
