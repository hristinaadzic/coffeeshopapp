@extends('layouts.layout')
@section('content')

    <div class="container my-5">
        <div class="row mb-4">
            <div class="col-md-3">
                <h5 class="text-coffee mb-3">Categories</h5>
                <ul class="list-group mb-4">
                    <li class="list-group-item {{ request('category') == null ? 'active' : '' }}">
                        <a href="{{ route('products.index', request()->except(['page', 'category'])) }}"
                           class="{{ request('category') == null ? 'text-white' : 'text-coffee' }}">All</a>
                    </li>
                    @foreach($categories as $category)
                        <li class="list-group-item {{ request('category') == $category->id ? 'active' : '' }}">
                            <a href="{{ route('products.index', array_merge(request()->except(['page', 'category']), ['category' => $category->id])) }}"
                               class="{{ request('category') == $category->id ? 'text-white' : 'text-coffee' }}">
                                {{ $category->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>

                <h5 class="text-coffee mb-2">Price (€)</h5>
                <form method="GET" action="{{ route('products.index') }}">
                    <input type="hidden" name="category" value="{{ request('category') }}">
                    <div class="mb-2">
                        <input type="number" step="0.01" name="min_price" class="form-control" placeholder="Min" value="{{ request('min_price') }}">
                    </div>
                    <div class="mb-2">
                        <input type="number" step="0.01" name="max_price" class="form-control" placeholder="Max" value="{{ request('max_price') }}">
                    </div>
                    <button type="submit" class="btn btn-coffee w-100">Filter</button>
                </form>
            </div>

            <div class="col-md-9">
                <div class="row">
                    @forelse($products as $product)
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <img src="{{ asset($product->image) }}" class="card-img-top" alt="{{ $product->name }}">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title text-coffee">{{ $product->name }}</h5>
                                    <p class="card-text">{{ $product->description }}</p>

                                    @if($product->sizes->count())
                                        <p class="text-orange fw-bold">Prices by size:</p>
                                        <ul>
                                            @foreach($product->sizes as $size)
                                                <li>{{ $size->name }}: {{ number_format($size->pivot->price, 2) }} €</li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <p class="text-coffee fw-bold">Price: {{ number_format($product->price ?? 0, 2) }} €</p>
                                    @endif

                                    <div class="mt-auto">
                                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                            @csrf
                                            @if($product->sizes->count())
                                                <select name="size_id" class="form-select mb-2">
                                                    @foreach($product->sizes as $size)
                                                        <option value="{{ $size->id }}">
                                                            {{ $size->name }} - {{ number_format($size->pivot->price, 2) }} €
                                                        </option>
                                                    @endforeach
                                                </select>
                                            @endif
                                            <button type="submit" class="btn btn-coffee w-100">Add to cart</button>
                                        </form>
                                    </div>

                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-5">
                            <div class="alert alert-info mb-0">
                                No products available.
                            </div>
                        </div>
                    @endforelse

                </div>

                <div class="d-flex justify-content-center">
                    {{ $products->withQueryString()->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>


@endsection
