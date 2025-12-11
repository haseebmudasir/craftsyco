<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'category',
        'category_id',
        'description',
        'price',
        'image',
    ];

    public function getDisplayPriceAttribute()
    {
        return 'Rs. ' . number_format($this->price, 0);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class)->where('is_approved', true)->latest();
    }
}
