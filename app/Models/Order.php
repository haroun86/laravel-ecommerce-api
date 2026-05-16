<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'total_amount',
        'status',
        'shipping_address',
        'phone_number'
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function products()
    {
        // مع جلب البيانات الإضافية من الجدول الوسيط (Pivot)
        return $this->belongsToMany(Product::class)
        ->withPivot('quantity', 'price')->withTimestamps();
    }
}
