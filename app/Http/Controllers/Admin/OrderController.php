<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Events\OrderStatusUpdated;
use App\Notifications\OrderStatusPush;


class OrderController extends Controller
{
    public function index(){ $orders = Order::latest()->paginate(30); return view('admin.orders.index', compact('orders')); }

    public function show(Order $order){ return view('admin.orders.show', compact('order')); }

    public function update(Request $r, Order $order){
        $r->validate(['status'=>'required|in:pending,shipped,delivered']);
        $order->update(['status'=>$r->status]);
        // broadcast event
        event(new OrderStatusUpdated($order));
        // web push notification
        $order->customer->notify(new OrderStatusPush($order));
        return back()->with('success','Status updated');
    }
}
