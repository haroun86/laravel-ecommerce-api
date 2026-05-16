<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug', // تأكد من وجود هذا السطر هنا
        'description',
        'price',
        'stock_quantity',
        'image_path',
        'is_active'
    ];
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orders()
    {
        return $this->belongsToMany(Order::class)
        ->withPivot('quantity', 'price')->withTimestamps();
    }
}
