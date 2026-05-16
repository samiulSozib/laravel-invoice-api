<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomerRequest;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $query=$request->user()->customers();

        if($request->has('search')){
            $query->where('name','like','%'.$request->search.'%');
        }
        $customers=$query->paginate(20);

        return response()->json([
            'success'=>true,
            'message'=>'Customers retrieved Success',
            'data'=>$customers
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CustomerRequest $request)
    {
        //
        $data=$request->validated();

        $data['user_id']=$request->user()->id;

        $customer=Customer::create($data);

        return response()->json([
            'success'=>true,
            'message'=>'Customer Created Success',
            'data'=>$customer
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        //
        $customer=$request->user()->customers()->find($id);

        if(!$customer){
            return response()->json([
                'success'=>false,
                'message'=>'Customer Not Found',
            ]);
        }

        return response()->json([
            'success'=>true,
            'message'=>'Customer Created Success',
            'data'=>$customer
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CustomerRequest $request, string $id)
    {
        //
        $customer=$request->user()->customers()->find($id);

        if(!$customer){
            return response()->json([
                'success'=>false,
                'message'=>'Customer Not Found',
            ]);
        }

        $data=$request->validated();

        $customer->update($data);

        return response()->json([
            'success'=>true,
            'message'=>'Customer Created Success',
            'data'=>$customer
        ]);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        //
        $customer=$request->user()->customers()->find($id);

        if(!$customer){
            return response()->json([
                'success'=>false,
                'message'=>'Customer Not Found',
            ]);
        }

        $customer->delete();

        return response()->json([
            'success'=>true,
            'message'=>'Customer Deleted Success'
        ]);
    }
}
