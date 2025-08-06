<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wilaya extends Model
{
    protected $fillables = [
        "name","home_delivery_price","desk_delivery_price"
        
    ];
}
