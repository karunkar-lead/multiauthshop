@extends('layouts.customerlayout')
@section('content')
<div class="">
    <h2>Order Details</h2>
    
    {{-- @foreach($order->items as $item) --}}
        <div class="card mb-2 p-2">
            <p><strong>Product:</strong> {{ $order->items->product->name }}</p>
            <p><strong>Quantity:</strong> {{ $order->items->qty }}</p>
            <p><strong>Price:</strong> {{ $order->items->price }}</p>
            <p><strong>Total Price:</strong> {{ $order->total }}</p>
            <p><strong>Status:</strong> {{ $order->status }}</p>
        </div>
    {{-- @endforeach --}}
</div>
@endsection
