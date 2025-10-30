@extends('layouts.layout')

@section('content')
    <div class="container my-5">
        <h2 class="mb-4">Checkout</h2>

        @if(empty($cart))
            <div class="alert alert-warning text-center">
                Your cart is empty. <a href="{{ route('products.index') }}">Go shopping</a>.
            </div>
        @else
            <div class="card shadow p-4">
                <h4 class="mb-3">Order Summary</h4>

                <table class="table align-middle">
                    <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price (€)</th>
                        <th>Quantity</th>
                        <th>Subtotal (€)</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($cart as $item)
                        <tr>
                            <td>{{ $item['name'] }}</td>
                            <td>{{ number_format($item['price'], 2) }}</td>
                            <td>{{ $item['quantity'] }}</td>
                            <td>{{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

                <div class="text-end mt-3">
                    <h4>Total: <span class="text-success">{{ number_format($total, 2) }} €</span></h4>
                </div>

                <form action="{{ route('checkout.process') }}" method="POST" class="mt-4">
                    @csrf
                    <button type="submit" class="btn btn-primary w-100">Confirm Order</button>
                </form>
            </div>
        @endif
    </div>
@endsection
