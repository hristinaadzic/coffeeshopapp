@extends('layouts.layout')

@section('content')
    <div class="container my-5">
        <h2 class="mb-4">All Orders</h2>
        <div class="d-flex justify-content-between mb-3">
            <form method="GET" action="{{ route('admin.orders.index') }}" class="row g-3 mb-4">
                <!-- Filter status -->
                <div class="col-md-3">
                    <label for="delivered" class="form-label fw-bold">Status</label>
                    <select name="delivered" id="delivered" class="form-select form-control" onchange="this.form.submit()">
                        <option value="" {{ request('delivered') === null ? 'selected' : '' }}>All</option>
                        <option value="1" {{ request('delivered') === '1' ? 'selected' : '' }}>Delivered</option>
                        <option value="0" {{ request('delivered') === '0' ? 'selected' : '' }}>Not Delivered</option>
                    </select>
                </div>

                <!-- Filter korisnik -->
                <div class="col-md-3">
                    <label for="user_id" class="form-label fw-bold">User</label>
                    <select name="user_id" id="user_id" class="form-select form-control" onchange="this.form.submit()">
                        <option value="">All users</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->first_name }} {{ $user->last_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter po datumu -->
                <div class="col-md-2">
                    <label for="date_from" class="form-label fw-bold">From</label>
                    <input type="date" name="date_from" id="date_from" class="form-control" value="{{ request('date_from') }}">
                </div>
                <div class="col-md-2">
                    <label for="date_to" class="form-label fw-bold">To</label>
                    <input type="date" name="date_to" id="date_to" class="form-control" value="{{ request('date_to') }}">
                </div>

                <!-- Dugme -->
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-coffee w-100 mr-3">Apply</button>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary w-100">Clear</a>

                </div>
            </form>
        </div>

    @if($orders->count())
            <table class="table table-bordered">
                <thead>
                <tr>
                    <th>#</th>
                    <th>User</th>
                    <th>Total Price</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                @forelse($orders as $index => $order)
                    <tr>
                        <td>{{ $orders->firstItem() + $index }}</td>
                        <td>{{ $order->user->first_name }} {{ $order->user->last_name }}</td>
                        <td>{{ number_format($order->total_price, 2) }} €</td>
                        <td>
                            @if($order->delivered)
                                <span class="badge bg-success fs-6 text-white">Delivered</span>
                            @else
                                <span class="badge bg-warning text-dark fs-6">Not Delivered</span>
                            @endif
                        </td>
                        <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                        <td>
                            @if(!$order->delivered)
                                <form method="POST" action="{{ route('admin.orders.deliver', $order) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-primary">
                                        Mark as Delivered
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">No orders found.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>

            <div class="d-flex justify-content-center">
                {{ $orders->withQueryString()->links('pagination::bootstrap-5') }}
            </div>
        @else
            <div class="alert alert-info">No orders found.</div>
        @endif
    </div>
@endsection
