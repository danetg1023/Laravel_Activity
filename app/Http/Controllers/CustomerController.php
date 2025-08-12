<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Http\Requests\CustomerStoreRequest;
use App\Http\Resources\CustomerResource;
use App\Http\Requests\CustomerUpdateRequest;

class CustomerController extends Controller
{
//Display a listing of the resource.
   public function index()
    {
        return Customer::all();

    }

//Store a newly created resource in storage.
    public function store(CustomerStoreRequest $request)
    {
        try{
                Customer::create(
                    $request->validated()

                );
                return response()->json('Record Saved!',200);

        }

        catch(Exception $e){

             return response()->json($e->getMessage(),200);

        }

    }

//Display the specified resource.

    public function show(Customer $customerid)
    {
        return new CustomerResource($customerid);
    }


//Update the specified resource in storage.

    public function update(CustomerUpdateRequest $request, Customer $customerid)
    {
         try{
                $customerid->update($request->validated()
         );
         return response()->json('Record Upadated!',200);


        }


        catch(Exception $e){

             return response()->json($e->getMessage(),200);

        }



    }

//Remove the specified resource from storage.

    public function destroy(Customer $customerid)
    {
        try{
                $customerid->delete(
         );
         return response()->json('Record Deleted!',200);


        }


        catch(Exception $e){

             return response()->json($e->getMessage(),200);

        }
    }

}
