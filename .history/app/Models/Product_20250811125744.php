<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'code_product',
        'description',
        'category',
        'price',
        'image',
    ];
}
