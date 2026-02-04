<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class foodItems extends Model
{
    protected $table = "food_items";

    protected $fillable = [
        'food_label',
        'food_code',
        'category_id',
        'tax_rate_id',
        'price'
    ];
}
