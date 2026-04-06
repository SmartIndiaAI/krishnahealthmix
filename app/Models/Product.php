<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name', 'slug', 'description', 
        'price', 'old_price', 'image', 
        'stock', 'featured'
    ];

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
