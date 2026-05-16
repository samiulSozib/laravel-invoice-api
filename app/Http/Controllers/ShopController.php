<?php

namespace App\Http\Controllers;

use App\Http\Requests\ShopRequest;
use App\Models\Shops;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ShopController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        //$query=Shops::query();
        //$query=Shops::with('user');
        //$query=Shops::where('user_id',$request->user()->id);
        $query=$request->user()->shops();

        if($request->has('search')){
            $query->where('name','like','%'.$request->search.'%');
        }

        $shops=$query->paginate(20);

        return response()->json([
            'success'=>true,
            'message'=>'Shops retrieved successfully',
            'data'=>$shops
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ShopRequest $request)
    {
        //

        $data=$request->validated();

        $data['user_id']=$request->user()->id;

        if($request->hasFile('logo')){
            $data['logo']=$request->file('logo')->store('shops','public');
        }

        $shop=Shops::create($data);

        return response()->json([
            'success'=>true,
            'message'=>'Shop created successfully',
            'data'=>$shop
        ],201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request,$id)
    {
        //
        //$shop=Shops::with('user')->find($id);
        //$shop=Shops::where('id',$id)->where('user_id',$request->user()->id)->first();

        $shop=$request->user()->shops()->find($id);

        if(!$shop){
            return response()->json([
                'success'=>false,
                'message'=>'Shop not found',
            ],404);
        }

        return response()->json([
            'success'=>true,
            'message'=>'Shop retrieved successfully',
            'data'=>$shop
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ShopRequest $request, $id)
    {
        //
        $shop=$request->user()->shops()->find($id);


        if(!$shop){
            return response()->json([
                'success'=>false,
                'message'=>'Shop Not Found'
            ]);
        }

        $data=$request->validated();

        if($request->hasFile('logo')){
            if($shop->logo && Storage::disk('public')->exists($shop->logo)){
                Storage::disk('public')->delete($shop->logo);
            }

            $path=$request->file('logo')->store('shop','public');
            $data['logo']=$path;
        }

        $shop->update($data);

        return response()->json([
            'success'=>true,
            'message'=>'Shop Updated success',
            'data'=>$shop
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request,$id)
    {
        //

        $shop=$request->user()->shops()->find($id);


        if(!$shop){
            return response()->json([
                'success'=>false,
                'message'=>'Shop Not Found'
            ]);
        }

        if($shop->logo && Storage::disk('public')->exists($shop->logo)){
            Storage::disk('public')->delete($shop->logo);
        }

        $shop->delete();

        return response()->json([
            'success'=>true,
            'message'=>'Shop Deleted Success'
        ]);
    }
}
