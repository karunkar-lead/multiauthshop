@extends('layouts.customerlayout')
@section('content')
<div class="container py-4">
    <h2 class="mb-4 fw-bold">My Orders</h2>

    @forelse($orders as $order)
        <div class="card shadow-sm mb-4 border-0 rounded-3">
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Order #{{ $order->id }}</span>
                <span class="badge 
                    @if($order->status == 'pending') bg-warning text-dark 
                    @elseif($order->status == 'shipped') bg-info 
                    @elseif($order->status == 'delivered') bg-success 
                    @else bg-secondary 
                    @endif">
                    {{ ucfirst($order->status) }}
                </span>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    {{-- @foreach($order->items as $item) --}}
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong>{{ $order->items->product->name }}</strong>  
                                <br>
                                <small class="text-muted">Qty: {{ $order->items->qty }}</small>
                            </div>
                            <span class="fw-semibold text-success">${{ number_format($order->items->price * $order->items->qty, 2) }}</span>
                        </li>
                    {{-- @endforeach --}}
                </ul>
                <div class="mt-3 text-end">
                    <span class="fw-bold">Total: </span>
                    <span class="fw-bold text-primary">${{ number_format($order->total, 2) }}</span>
                </div>
            </div>
        </div>
    @empty
        <div class="alert alert-info">You have no orders yet.</div>
    @endforelse
</div>
@endsection
