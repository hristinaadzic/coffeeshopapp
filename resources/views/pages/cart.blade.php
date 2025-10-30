@extends('layouts.layout')

@section('content')
    <div class="container my-5">
        <h2 class="mb-4">Shopping Cart</h2>

        @if(empty($cart))
            <div class="alert alert-info text-center">
                Your cart is empty. <a href="{{ route('products.index') }}">Go shopping</a>.
            </div>
        @else
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                    <tr>
                        <th>Image</th>
                        <th>Product</th>
                        <th>Price (€)</th>
                        <th>Quantity</th>
                        <th>Subtotal (€)</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($cart as $id => $item)
                        <tr>
                            <td width="100">
                                <img src="{{ asset($item['image']) }}" class="img-fluid rounded" alt="{{ $item['name'] }}">
                            </td>
                            <td>{{ $item['name'] }}</td>
                            <td>{{ number_format($item['price'], 2) }}</td>
                            <td>
                                <form action="{{ route('cart.update', $id) }}" method="POST" class="d-flex">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="quantity[{{ $id }}]" value="{{ $item['quantity'] }}" min="1" class="form-control" style="width:80px;">
                                    <button class="btn btn-sm btn-outline-primary">Update</button>
                                </form>
                            </td>
                            <td>{{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                            <td>
                                <form action="{{ route('cart.remove', $id) }}" method="POST" onsubmit="return confirm('Remove this item?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-4">
                <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Clear entire cart?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline-danger">Clear Cart</button>
                </form>

                <h4>Total: <span class="text-success">{{ number_format($total, 2) }} €</span></h4>

                <a href="{{ route('checkout') }}" class="btn btn-success">Proceed to Checkout</a>
            </div>
        @endif
    </div>
@endsection
