<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    protected $fillable = ['rental_id', 'product_id', 'quantity', 'price_at_time'];

public function product() {
    return $this->belongsTo(Product::class);
}
}
