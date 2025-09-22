@extends('layouts.customerlayout')

@section('content')
    <div>
        <h2>Welcome, {{ auth('customer')->user()->name }}</h2>
        <p>You are logged in as Customer</p>

        <form method="POST" action="{{ route('customer.logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
@endsection

@section('script')
    <script>
        window.CUSTOMER_ID = {{ auth()->id() }};
    </script>
    @vite('resources')
    @vite([
        'resources/js/order-listen.js',
    ])
@endsection