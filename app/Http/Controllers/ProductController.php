<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $query=$request->user()->products();

        if($request->has('search')){
            $query->where('name','like','%'.$request->search,'%');
        }

        $products=$query->paginate(20);

        return response()->json([
            'success'=>true,
            'message'=>'Products retrieved success',
            'data'=>$products
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductRequest $request)
    {
        //

        $data=$request->validated();

        DB::beginTransaction();
        try{

        $product=Product::create([
            'name'=>$data['name'] ?? null,
            'unit_price'=>$data['unit_price'],
            'unit_of_measure'=>$data['unit_of_measure'],
            'product_category_id'=>$data['product_category_id'],
            'user_id'=>$request->user()->id,
        ]);

        if($request->hasFile('images')){
            foreach($request->file('images') as $image){
                $path=$image->store('products','public');

                $product->images()->create(['image_url'=>$path]);
            }
        }

        DB::commit();

        return response()->json([
            'success'=>true,
            'message'=>'Product Created Success',
            'data'=>$product
        ]);



        }catch(\Exception $e){
            DB::rollBack();
            return response()->json([
                'success'=>false,
                'message'=>'Product creation failed',
                'error'=>$e->getMessage()
            ],500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        //
        $product=$request->user()->products()->with(['images','category'])->find($id);

        if(!$product){
            return response()->json([
                'success'=>false,
                'message'=>'Product not found'
            ],404);
        }

        return response()->json([
            'success'=>true,
            'message'=>'Product retrieved successfully',
            'data'=>$product
        ]);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductRequest $request, string $id)
    {
        //
        $product=$request->user()->products()->with('images')->find($id);

        if(!$product){
            return response()->json([
                'success'=>false,
                'message'=>'Product not found'
            ],404);
        }

        $data=$request->validated();

        DB::beginTransaction();

        try{
            $product->update([
                'name'=>$data['name']??$product->name,
                'unit_price'=>$data['unit_price']??$product->unit_price,
                'unit_of_measure'=>$data['unit_of_measure']??$product->unit_of_measure,
                'product_category_id'=>$data['product_category_id']??$product->product_category_id,
            ]);

            if($request->hasFile('images')){
                foreach($request->file('images') as $image){
                    $path=$image->store('products','public');
                    $product->images()->create(['image_url'=>$path]);
                }
            }
            DB::commit();

            return response()->json([
                'success'=>true,
                'message'=>'Product update success',
                'data'=>$product
            ]);
        }catch(\Exception $e){
            DB::rollBack();
            return response()->json([
                'success'=>false,
                'message'=>$e->getMessage()
            ],500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        //
        $product=$request->user()->products()->with(['images','category'])->find($id);

        if(!$product){
            return response()->json([
                'success'=>false,
                'message'=>'Product not found'
            ],404);
        }

        DB::beginTransaction();
        try{
            foreach($product->images as $image){
                if(Storage::disk('public')->exists($image->image_url)){
                    Storage::disk('public')->delete($image->image_url);
                }
            }
            $product->images->delete();
            $product->delete();

            DB::commit();
            return response()->json([
                'success'=>true,
                'message'=>'Product delete successfully'
            ]);
        }catch(\Exception $e){
            DB::rollBack();
            return response()->json([
                'success'=>false,
                'message'=>'Product delete failed',
            ],500);
        }
    }
}
