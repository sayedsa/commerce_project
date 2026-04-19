<?php

namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AddToCartController extends Controller
{
     public $cart=[];
     function __construct() 
     {
       $this->cart=Session::get('cart', []);
     }
    function store(Request $request, $id){
 
   
    $product = Product::findOrFail($id);
    Session::flush();
  $this->cart[$product->id] = [
        'id'=>$product->id,
         'image'=>$product->image,
          'name'=>$product->name,
           'price'=>$product->price,
            'color'=>$request->color,
             'qty'=>$request->qty

    ];

    Session::put('cart',  $this->cart);

    return response([
        'status' =>'ok',
        'message'=>'product added to card',
        'cart_count'=>0,
    ]);

    }
}
