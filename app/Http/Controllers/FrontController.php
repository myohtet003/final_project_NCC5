<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;


use Session;

use App\cart;

class FrontController extends Controller
{

    

    public function categoryView()
    {
       $category_id    = request()->id;

       $books       = Book::where("category_id","=",$category_id)->get();


       return view('front.view-book',compact('books'));

    }

    public function detailView()
    {
        $book_id    = request()->id;

        $book       = Book::find($book_id);

        return view('front.detail-book',compact('book'));

    }

    public function getAddToCartQty(Request $request)
    {
        $pid        = request()->id;
        $pqty       = request()->pqty;        
        $item       = Book::find($pid);
       
        $oldCart     = Session::has('cart') ? Session::get('cart') : null;

        $cart        = new Cart($oldCart);

        $cart->addQty($item, $pid, $pqty);

        $request->session()->put('cart',$cart);

        return back()->with('info',"Book added to Cart Successfully !");
    }


    public function getCart(Request $request)
    {
        if(!Session::has('cart'))
        {
            return view('front.shopping-cart');
        }

        $oldCart = Session::get('cart');
        $cart    = new Cart($oldCart);

        return view('front.shopping-cart', [     'books'        => $cart->items, 
                                                'totalPrice'      => $cart->totalPrice,
                                                'totalQty'        => $cart->totalQty,
                                         ]);
    }


    public function getSubToCart(Request $request)
    {
        $id         = request()->id;        
        $item       = Book::find($id);

        $oldCart    = Session::has('cart') ? Session::get('cart') : null;
        $cart       = new Cart($oldCart);

        $cart->sub($item, $id);

        $request->session()->put('cart',$cart);

        return back();
    }

    public function getAddToCart(Request $request)
    {
        $id         = request()->id;        
        $item       = Book::find($id);

        $oldCart    = Session::has('cart') ? Session::get('cart') : null;
        $cart       = new Cart($oldCart);


        $cart->add($item, $id);


        $request->session()->put('cart',$cart);

        return back();
    }

    public function getRemoveFromCart(Request $request)
    {
        $id         = request()->id;        
        $item       = Book::find($id);

        $oldCart    = Session::has('cart') ? Session::get('cart') : null;
        $cart       = new Cart($oldCart);

        $cart->remove($item, $id);

        $request->session()->put('cart',$cart);

        $checkcart = $request->session()->get("cart");
        if($checkcart->totalQty == 0)
        {
            return redirect('/book/clearCart');
        }

        return back();
    }

          public function getClearCart(Request $request)
        {
            if ($request->session()->has('cart')) {
                $request->session()->forget('cart');
            }

            return redirect('/');
        }

    public function getCheckout()
    {
        if(!Session::has('cart'))
        {
            return redirect("/");
        }
        $oldCart = Session::get('cart');
        $cart    = new Cart($oldCart); 
        return view('front.checkout', ['total' => $cart->totalPrice]);
    }

        public function getOrder(Request $request)
    {
        if(!Session::has('cart'))
        {
            return redirect("/");
        }


        $oldCart = Session::get('cart');
        $cart    = new Cart($oldCart);


        $order = new Order();

        // dd(auth()->user()->id);
            
            $order->user_id        = auth()->user()->id;
            $order->totalPrice     = $cart->totalPrice;         
            $order->totalQty       = $cart->totalQty;
            $order->status         = "";           
            $order->remark         = "";           
         
        $order->save();


        $products = $cart->items;


        foreach($products as $product)         
        {           
            $orderitem = new OrderItem();

            
                    $orderitem->order_id          = $order->id;
                    $orderitem->user_id           = auth()->user()->id;

                    $orderitem->book_id           = $product['item']['id'];
                    $orderitem->name              = $product['item']['name'];
                    $orderitem->price             = $product['item']['price'];
                    $orderitem->qty               = $product['qty'];               
                    $orderitem->amount            = $product['item']['price'] * $product['qty']; 
                    $orderitem->status            = "";                   
                    $orderitem->remark            = "";                   
                 
            $orderitem->save();

        }


        $order      = Order::find($order->id);
        $orderitems = OrderItem::where('order_id','=',$order->id)->get();

        if(Session::has('cart'))
        {
            $request->session()->forget('cart');
        }

        return view('boucher',compact ('order','orderitems'));


    }


    public function getPayment(Request $request)
    {

        $order_id       = request()->order_id;
       
        $payment_amount = Order::where("id","=","$order_id")->value("totalPrice");

        return view('payment',compact('order_id','payment_amount'));
    }

    public function createPayment(Request $request)
    {
        $order_id           = request()->order_id;
        $amount             = request()->payment_amount;
        $phone              = request()->phone;
        $transaction        = request()->transaction;

        $payment = new Payment();

            $payment->order_id      = $order_id;
            $payment->amount        = $amount;
            $payment->phone         = $phone;
            $payment->transaction   = $transaction;

        $payment->save();

        return redirect("/")->with('info',"အားပေးမှုကို ကျေးဇူးတင်ပါသည်");

    }

    public function listhistory()
    {
    $userId = auth()->id();
    $order_items = OrderItem::where('user_id', $userId)->get();

    return view('front.history', compact('order_items'));
    }

  public function paymenthistory()
{
    $userId = auth()->id();

    // Get the order IDs that belong to the current user
    $orderIds = Order::where('user_id', $userId)->pluck('id');

    // Then get payments where the order_id is in that list
    $payments = Payment::whereIn('order_id', $orderIds)->get();

    return view('front.paymenthistory', compact('payments'));
}

}

