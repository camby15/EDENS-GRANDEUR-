<?php

namespace App\Models\Store;

use Illuminate\Database\Eloquent\Model;
use App\Models\Catalog\Product;

class Wishlist extends Model
{
    protected $fillable=['user_id','product_id','cart_id','price','amount','quantity'];

    public function product(){
        return $this->belongsTo(Product::class,'product_id');
    }
}
