<?php

namespace App\Http\Controllers;

use App\Http\Requests\InvoiceRequest;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    //
    public function index(Request $request)
    {
        //
        $query = $request->user()->invoices()->with('invoiceItems');

        if($request->has('customer_id')){
            $query->where('customer_id', $request->customer_id);
        }

        if($request->has('shop_id')){
            $query->where('shop_id', $request->shop_id);
        }

        if($request->has('status')){
            $query->where('status', $request->status);
        }

        if($request->has('date_from') && $request->has('date_to')){
            $query->whereBetween('created_at', [$request->date_from, $request->date_to]);
        }

        $invoices = $query->paginate(20);

        return response()->json([
            'success'=>true,
            'message'=>'Invoices retrieved successfully',
            'data'=>$invoices
        ],200);


    }

    public function store(InvoiceRequest $request)
    {
        //
        $data= $request->validated();
        $data['user_id'] = $request->user()->id;

        DB::beginTransaction();

        try{

        $invoice=Invoice::create([
            'user_id' => $data['user_id'],
            'customer_id' => $data['customer_id'],
            'shop_id' => $data['shop_id'],
            'tax' => $data['tax'],
            'discount' => $data['discount'],
            'sub_total' => $data['sub_total'],
            'due' => $data['due'],
            'total' => $data['total'],
            'status' => $data['status'],
            'shipping_cost' => $data['shipping_cost'],
            'payable_date' => $data['payable_date']
        ]);

        foreach($data['items'] as $item){
            $invoice->invoiceItems()->create([
                'product_name' => $item['product_name'],
                'product_price' => $item['product_price'],
                'quantity' => $item['quantity'],
                'unit_of_measure' => $item['unit_of_measure'],
                'discount' => $item['discount'],
                'discount_type' => $item['discount_type'],
                'vat' => $item['vat'],
                'total' => $item['total']
            ]);

        }

        $user = $request->user();
        // $user->incrementEach([
        //     'total_sales_amount' => $data['total']??0,
        //     'total_unpaid_amount' => $data['due']??0,
        // ]);

        $user->increment('total_sales_amount', $data['total']??0);
        $user->increment('total_unpaid_amount', $data['due']??0);


        DB::commit();

        return response()->json([
            'success'=>true,
            'message'=>'Invoice created successfully',
            'data'=>$invoice->load('invoiceItems')
        ],201);

        }catch(\Exception $e){
            DB::rollBack();
            return response()->json([
                'success'=>false,
                'message'=>$e->getMessage()
            ],500);
        }



    }

    public function show(Request $request, $id)
    {
        //
        $invoice = $request->user()->invoices()->with('invoiceItems')->find($id);
        if(!$invoice){
            return response()->json([
                'success'=>false,
                'message'=>'Invoice not found'
            ],404);
        }

        return response()->json([
            'success'=>true,
            'message'=>'Invoice retrieved successfully',
            'data'=>$invoice
        ],200);
    }

    public function destroy(Request $request, $id)
    {
        //
        $invoice = $request->user()->invoices()->find($id);
        if(!$invoice){
            return response()->json([
                'success'=>false,
                'message'=>'Invoice not found'
            ],404);
        }

        $user = $request->user();
        $user->decrement('total_sales_amount', $invoice->total??0);
        $user->decrement('total_unpaid_amount', $invoice->due??0);

        $customer = $invoice->customer;
        $customer->decrement('total_due_amount', $invoice->due??0);

        $invoice->invoiceItems()->delete();

        $invoice->delete();

        return response()->json([
            'success'=>true,
            'message'=>'Invoice deleted successfully'
        ],200);
    }

    public function payDue(Request $request, $id)
    {
        $invoice = $request->user()->invoices()->find($id);
        if(!$invoice){
            return response()->json([
                'success'=>false,
                'message'=>'Invoice not found'
            ],404);
        }

        if($invoice->due <= 0){
            return response()->json([
                'success'=>false,
                'message'=>'No due amount to pay'
            ],400);
        }

        if($request->payment_amount > $invoice->due){
            return response()->json([
                'success'=>false,
                'message'=>'Payment amount exceeds due amount'
            ],400);
        }

        $new_due = $invoice->due - $request->payment_amount;
        $new_status='partial';

        if($new_due <= 0){
            $new_status='paid';
            $new_due = 0;
        }

        DB::beginTransaction();

       try{
            $invoice->update([
                'due' => $new_due,
                'status' => $new_status
            ]);

            $user = $request->user();

            $user->decrement('total_unpaid_amount', $request->payment_amount);
            $user->increment('total_sales_amount', $request->payment_amount);

            $customer = $invoice->customer;
            $customer->decrement('total_due', $request->payment_amount);

            DB::commit();

            return response()->json([
            'success'=>true,
            'message'=>'Payment successful',
            'data'=>$invoice
        ],200);

       }catch(\Exception $e){
        Db::rollBack();
            return response()->json([
                'success'=>false,
                'message'=>$e->getMessage()
            ],500);
       }




    }
}
