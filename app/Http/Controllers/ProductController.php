<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Http\Requests\ProductStoreRequest;
use App\Http\Resources\ProductResource;
use App\Http\Requests\ProductUpdateRequest;

class ProductController extends Controller
{


//Display a listing of the resource.
   public function index()
    {
        return Product::all();

    }

//Store a newly created resource in storage.
    public function store(ProductStoreRequest $request)
    {
        try{
                Product::create(
                    $request->validated()

                );
                return response()->json('Record Saved!',200);

        }

        catch(Exception $e){

             return response()->json($e->getMessage(),200);

        }

    }

//Display the specified resource.

    public function show(Product $productid)
    {
        return new ProductResource($productid);
    }


//Update the specified resource in storage.

    public function update(ProductUpdateRequest $request, Product $productid)
    {
         try{
                $productid->update($request->validated()
         );
         return response()->json('Record Upadated!',200);


        }


        catch(Exception $e){

             return response()->json($e->getMessage(),200);

        }



    }

//Remove the specified resource from storage.

    public function destroy(Product $productid)
    {
        try{
                $productid->delete(
         );
         return response()->json('Record Deleted!',200);


        }


        catch(Exception $e){

             return response()->json($e->getMessage(),200);

        }
    }

}


