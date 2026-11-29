<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;

    protected $table = 'shop.products';

    protected $fillable = [
        'product_name',
        'product_description',
        'price',
        'quantity',
        'is_active',
    ];
}
