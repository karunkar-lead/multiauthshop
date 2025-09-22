@extends('layouts.customerlayout')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-4">

                    {{-- Product Title & Description --}}
                    <h2 class="fw-bold text-primary mb-2">{{ $product->name }}</h2>
                    <p class="text-muted">{{ $product->description }}</p>

                    {{-- Price --}}
                    <h4 class="fw-semibold mb-3">
                        <span class="text-dark">Price:</span>
                        <span class="text-success">${{ number_format($product->price, 2) }}</span>
                    </h4>

                    {{-- Product Image --}}
                    @if($product->image)
                        <div class="text-center mb-4">
                            <img src="{{ asset('storage/' . $product->image) }}" 
                                 class="img-fluid rounded border shadow-sm" 
                                 style="max-height: 250px;" 
                                 alt="{{ $product->name }}">
                        </div>
                    @endif

                    {{-- Order Form --}}
                    <form action="{{ route('orders.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        <div class="row g-3 align-items-center">
                            <div class="col-md-4">
                                <label for="qty" class="form-label fw-semibold">Quantity</label>
                                <input type="number" name="qty" id="qty" 
                                       class="form-control" value="1" min="1">
                            </div>
                            <div class="col-md-8 d-flex align-items-end mt-5">
                                <button type="submit" class="btn btn-success px-4 py-2 fw-semibold">
                                    <i class="bi bi-cart-check"></i> Place Order
                                </button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
