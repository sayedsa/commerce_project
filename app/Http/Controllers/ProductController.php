<?php

namespace App\Http\Controllers;

use File;
use App\Models\Product;
use App\Models\ProductColor;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Laravel\Pail\File as PailFile;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProductStoreRequest;
use App\Http\Requests\ProductUpdateRequest;

class ProductController extends Controller

{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

    $products = Product::all();
        return view('admin.dashboard', ['products'=>$products]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
          $products = Product::all();
        return view('admin.product.create', compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductStoreRequest $request)
    {
   $product = new Product();
// store images: 
         if($request->hasFile('image')){
          $image = $request->file('image');
          $fileName=  $image->store('', 'public');
          $filePath = 'uploads/'.$fileName; 
          $product ->image = $filePath;
        }
  
    $product->name = $request['name'];
    $product->sku = $request['sku'];
    $product->price = $request['price'];
    $product->qty = $request['qty'];
    $product->short_description = $request['short_description'];
    $product->description =$request['description'];
    $product->save();

    // insert colors: 

    if($request->has('colors') && $request ->filled('colors')) {

    foreach($request->colors as $color){

     ProductColor::create([
        'product_id' =>$product->id,
        'name'=>$color
     ]);
    }
    }
 // store images: 
    if($request->hasFile('images')) {
        foreach($request->file ('images') as $image){
          $fileName=  $image->store('', 'public');
          $filePath = 'uploads/'.$fileName;

          ProductImage::create([
            'product_id'=>$product->id,
            'path'=>$filePath
          ]);
        }
    }
 
    
       return redirect()->route('product.index');

  

       }
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {


    //   $products = Product::all();
     $product = Product::with(['colors', 'images']) ->findOrFail($id);

        $colors = $product->colors->pluck('name')->toArray();
        return view ('admin.product.edit', ['product'=>$product, 'colors'=>$colors]);
    }






 
    public function update(ProductUpdateRequest $request, string $id)
    {
       $product = Product::findOrFail($id);
// store images: 
         if($request->hasFile('image')){

         File::delete(public_path($product->image));
          $image = $request->file('image');
          $fileName=  $image->store('', 'public');
          $filePath = 'uploads/'.$fileName; 
          $product ->image = $filePath;
        }
  
    $product->name = $request['name'];
    $product->sku = $request['sku'];
    $product->price = $request['price'];
    $product->qty = $request['qty'];
    $product->short_description = $request['short_description'];
    $product->description =$request['description'];
    $product->save();

    // insert colors: 

    if($request->has('colors') && $request ->filled('colors')) {

    foreach($request->colors as $color){

     ProductColor::create([
        'product_id' =>$product->id,
        'name'=>$color
     ]);
    }
    }
 // store images: 
    if($request->hasFile('images')) {
        foreach($request->file ('images') as $image){
          $fileName=  $image->store('', 'public');
          $filePath = 'uploads/'.$fileName;

          ProductImage::create([
            'product_id'=>$product->id,
            'path'=>$filePath
          ]);
        }
    }
 
    
       return redirect()->route('product.index');

  
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
       $product = Product::findOrFail($id);

       $product->colors()->delete();
       File::delete(public_path($product->image));

       foreach($product->images as $image){
        File::delete(public_path($image->path));
       }

       $product->delete();

       return redirect()->back();
    }
}
