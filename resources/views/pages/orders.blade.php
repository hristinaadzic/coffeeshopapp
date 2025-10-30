@extends('layouts.layout')
@section('content')
    <div class="container my-5">
        <h2 class="mb-4">My Orders</h2>

        @if($orders->count())
            <table class="table table-bordered">
                <thead>
                <tr>
                    <th>Order #</th>
                    <th>Date</th>
                    <th>Total (€)</th>
                    <th>Items</th>
                </tr>
                </thead>
                <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td>{{ $loop->iteration + ($orders->currentPage() - 1) * $orders->perPage() }}</td>
                        <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                        <td>{{ number_format($order->total_price, 2) }}</td>
                        <td>
                            <ul>
                                @foreach($order->items as $item)
                                    <li>{{ $item->product->name }} x {{ $item->quantity }} ({{ number_format($item->price, 2) }} €)</li>
                                @endforeach
                            </ul>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            <div class="d-flex justify-content-center">
                {{ $orders->links('pagination::bootstrap-5') }}
            </div>
        @else
            <div class="alert alert-info">
                You have no orders yet.
            </div>
        @endif
    </div>
@endsection
