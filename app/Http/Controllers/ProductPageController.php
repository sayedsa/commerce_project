<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductColor;
use SebastianBergmann\CodeCoverage\Report\Html\Colors;
use Symfony\Component\HttpFoundation\Session\Session;

class ProductPageController extends Controller
{
    function index(){
    
  
    $products = Product::all();
        return view('pages.home', ['products'=>$products]);
    }

    function show($id){

    $color = ProductColor::all();
    $product = Product::findOrFail($id);
    return view('pages.product-details', ['product'=>$product, 'color'=>$color]);
    }
}