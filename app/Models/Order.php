<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
      protected $fillable = [
        'customer_name',
        'phone',
        'wilaya',
        'address',
        'product_id',
        'quantity',
        'total_price',
        'delivery_method',
        'status',
    ];
    public function product(){
      return $this->belongsTo(Product::class);
    }
   
}
