<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

    $products = Cache::remember('products', 60*60*24, function() {
return Product::getProduct()->toArray();
    });

     $response = [
            'success' => true,
            'message' => 'Successfully get products data.',
            'data' => $products
      ];

        return response()->json($response, 200)->header('Cache-Control', 'public, max-age=300');
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "name" => "required",
            "price" => "required"
        ]);


        $product = Product::create($request->all());
        return response()->json([$product], 201);  
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return response()->json($product);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
         $request->validate([
            "name" => "required",
            "price" => "required"
        ]);



        $product->update($request->all());
        return response()->json($request->all());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return response()->json("berhasil di delete");
    }
}
