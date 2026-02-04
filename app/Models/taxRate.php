<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class taxRate extends Model
{
    protected $table = "tax_rates";

    protected $fillable = [
        'tax_label',
        'tax_rate',
    ];
}
