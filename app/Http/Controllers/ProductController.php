<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $products= Product::orderBy("id","desc")->paginate(3);
        return response()->json([
        "products"=> $products,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data=$request->validate([
            "name"=> ["required","string"],
            "description"=> ["required","string"],
            "category_id"=> ["required","exists:categories,id"],
            "price"=> ["required","numeric"],
            "quantity"=> ["required","integer"],
            "image"=>["required","image"],
        ]);
        if($request->hasFile("image")){
            $image=$request->file("image")->store("products","public");
            $data["image"]=$image;
        }
        $product=Product::create($data);
        return response()->json([
            "message"=>"product created with success",
            "product"=> $product,
        ]);
    }

    /**
     * Display the specified resource.
     */
  public function show($id)
{
    $product = Product::find($id);

    if (!$product) {
        return response()->json(['message' => 'Product not found'], 404);
    }

    return response()->json(['product' => $product]);
}


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
          $data=$request->validate([
            "name"=> ["required","string"],
            "description"=> ["required","string"],
            "category_id"=> ["required","exists:categories,id"],
            "price"=> ["required","numeric"],
            "quantity"=> ["required","integer"],
            "image"=>["nullable","image"],
        ]);
        if($request->hasFile("image")){
            $image=$request->file("image")->store("products","public");
            $data["image"]=$image;
        }
        $product->update($data);
        return response()->json([
            "message"=> "updated with success",
            "updated_product"=> $product,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return response()->json([
            "message"=> "Product deleted with success",
        ]);
    }
}
