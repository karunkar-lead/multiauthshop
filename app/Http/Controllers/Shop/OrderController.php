<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Events\OrderPlaced;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Auth::guard('customer')->user()->orders()->with('items')->latest()->get();
        return view('shop.orders.index', compact('orders'));
    }

    public function store(Request $r)
    {
        // $r->validate(['items'=>'required|array|min:1']);
        $r->validate([
            'product_id'=>'required',
            'qty'=>'required|min:1',
        ]);
        $customer = Auth::guard('customer')->user();

        return DB::transaction(function() use($r,$customer){
            $total = 0;
            $order = Order::create(['customer_id'=>$customer->id,'total'=>0,'status'=>'pending']);

            // foreach ($r->items as $it) {
                $product = Product::lockForUpdate()->findOrFail($r->product_id);
                $qty = max(1,intval($r->qty));
                if ($product->stock < $qty) throw new \Exception("Product {$product->name} out of stock");
                $product->stock -= $qty;
                $product->save();

                $price = $product->price;
                OrderItem::create(['order_id'=>$order->id,'product_id'=>$product->id,'qty'=>$qty,'price'=>$price]);
                $total += $price * $qty;
            // }

            $order->update(['total'=>$total]);
            event(new OrderPlaced($order));
            return redirect()->route('orders.show', $order->id)->with('success','Order placed');
        });
    }

    public function show($id)
    {
        $order = Order::with('items')->findOrFail($id);
        // $this->authorize('view', $order); // implement policy or check customer id
        return view('shop.orders.show', compact('order'));
    }
}
