<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::all();
        return response()->json([
            "categories"=> $categories,
        ],200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data=$request->validate([
            "name"=> ["required","string"],
            "image"=>["required","image"],
        ]);
        if($request->hasFile("image")){
            $path=$request->file("image")->store('categories','public');
            $data['image']=$path;
        }
        $category = Category::create($data);
        return response()->json([
            "message"=>"category added with success",
            "categorie"=>$category,
            "path"=> $path
        ],200);
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {   
    $categoryProducts = Category::find($category->id)->products;
       
        return response()->json([
            "category"=> $category,
            "Category_products"=> $categoryProducts
        ],200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $data=$request->validate([
            "name"=> ["required","string"],
            "image"=>["required","image"],
        ]);
        if($request->hasFile("image")){
            $path=$request->file("image")->store("categories","public");
            $data["image"]=$path;
        }

        $category->update($data);
        return response()->json([
            "message"=> "category infos updated with success",
            "updated_cateogry"=>$category
        ],200) ;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $category->delete();
        return response()->json([
            "message"=> "category deleted with success"
        ]) ;
    }
}
