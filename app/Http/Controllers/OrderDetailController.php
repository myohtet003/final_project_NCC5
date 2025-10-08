<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;

use Session;

use App\cart;

class OrderDetailController extends Controller
{
     public function listOrder()
    {
        $orders = Order::all();

        return view('front.list_order',compact('orders'));
    }

     public function deleteOrder()
    {
        Order::find(request()->id)->delete();
        
        return redirect('/admin/order/list')->with('del_info','Order Deleted Successfully!');
    }


      public function updOrder()
    {
        $order      = Order::find(request()->id);

        return view('front.upd-order',compact('order'));
    }

  public function updateOrder(Request $request)
    {
        $validator = validator( request()->all(),
        [
             
            "id"           => "required",         
        ]);

        if($validator->fails())
        {
            return back()->withErrors($validator)->withInput();
        }

        
        $order = Order::find(request()->id);

            $order->id              = $request->id;
            $order->user_id         = $request->user_id;
            $order->totalPrice      = $request->totalPrice;
            $order->totalQty        = $request->totalQty;
            $order->status          = request()->status;
            $order->remark          = request()->remark;

           
                   

        $order->save();

        return redirect('/admin/order/list')->with('upd_info','Order updated Successfully!');

    }


       public function listOrder_Item()
    {
        $order_items = OrderItem::all();

        return view('front.list_order_item',compact('order_items'));
    }

    public function deleteOrder_Item()
    {
        OrderItem::find(request()->id)->delete();
        
        return redirect('/admin/order_item/list')->with('del_info','Order_item Deleted Successfully!');
    }
      public function updOrder_Item()
    {
        $order_item      = OrderItem::find(request()->id);

        return view('front.upd-orderitem',compact('order_item'));
    }

      public function updateOrder_Item(Request $request)
    {
        $validator = validator( request()->all(),
        [
             
            "id"           => "required",         
        ]);

        if($validator->fails())
        {
            return back()->withErrors($validator)->withInput();
        }

        
        $order_item = OrderItem::find(request()->id);

            $order_item->id     = $request->id;
            $order_item->order_id        = $request->order_id;
            $order_item->user_id        = $request->user_id;
            $order_item->product_id        = $request->product_id;
            $order_item->name       = $request->name;
            $order_item->price            = $request->price;
            $order_item->qty            = $request->qty;
            $order_item->amount            = $request->amount;
            $order_item->status          = request()->status;
            $order_item->remark          = request()->remark;

           
                   

        $order_item->save();

        return redirect('/admin/order_item/list')->with('upd_info','Order updated Successfully!');

    }


         public function listpayment()
    {
        $payments = Payment::all();

        return view('front.list_payment',compact('payments'));
    }

     public function deletepayment()
    {
        Payment::find(request()->id)->delete();
        
        return redirect('/admin/payment/list')->with('del_info','Payment Deleted Successfully!');
    }

       public function updpayment()
    {
        $payment      = Payment::find(request()->id);

        return view('front.upd-payment',compact('payment'));
    }

      public function updatepayment(Request $request)
    {
        $validator = validator( request()->all(),
        [
             
            "id"           => "required",         
        ]);

        if($validator->fails())
        {
            return back()->withErrors($validator)->withInput();
        }

        
        $payment = Payment::find(request()->id);

            $payment->id     = $request->id;
            $payment->order_id        = $request->order_id;
            $payment->amount            = $request->amount;
            $payment->phone            = $request->phone;
            $payment->transaction            = $request->transaction;
            $payment->status          = request()->status;
            $payment->remark          = request()->remark;

           
                   

        $payment->save();

        return redirect('/admin/payment/list')->with('upd_info','Order updated Successfully!');

    }


}
