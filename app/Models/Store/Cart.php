<?php

namespace App\Models\Store;

use Illuminate\Database\Eloquent\Model;
use App\Models\Catalog\Product;
use App\Models\Sales\Order;

class Cart extends Model
{
    protected $fillable=['user_id','product_id','order_id','quantity','amount','price','status'];
    
    // public function product(){
    //     return $this->hasOne('App\Models\Catalog\Product','id','product_id');
    // }
    // public static function getAllProductFromCart(){
    //     return Cart::with('product')->where('user_id',auth()->user()->id)->get();
    // }
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
    public function order(){
        return $this->belongsTo(Order::class,'order_id');
    }
}
